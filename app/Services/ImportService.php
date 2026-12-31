<?php

namespace App\Services;

use App\Models\ExportLog;
use App\Models\FieldData;
use App\Models\ImportLog;
use App\Models\PageSectionField;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ImportService
{
    private ImportLog $importLog;
    private array $schemaCache = [];
    private array $tableExistsCache = [];
    private array $columnExistsCache = [];

    




    public function run(
        ImportLog $importLog,
        string $tempPath,
        bool $dataOnly,
        array &$importSummary,
        array $onlyTables = []
    ): void {
        $this->importLog = $importLog;
        $this->schemaCache = [];
        $this->tableExistsCache = [];
        $this->columnExistsCache = [];

        if ($this->detectScope($tempPath) === 'all') {
            $this->runAllTables($tempPath, $dataOnly, $importSummary, $onlyTables);
            return;
        }

        $allFiles = collect(File::files($tempPath . '/data'))
            ->keyBy(fn ($f) => $f->getFilenameWithoutExtension());

        $sequence = ExportLog::EXPORT_TABLE_SEQUENCES;

        
        if (!empty($onlyTables)) {
            $sequence = array_values(array_filter($sequence, fn ($t) => in_array($t, $onlyTables)));
        }

        $backupFiles = collect($sequence)
            ->map(fn ($tableName) => $allFiles->get($tableName))
            ->filter();

        $mapping = [];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        try {
            foreach ($backupFiles as $backupFile) {
                $tableName = $backupFile->getFilenameWithoutExtension();
                try {
                    $fileData = json_decode(File::get($backupFile->getRealPath()), true);
                    $records  = $fileData['records'] ?? $fileData;

                    if (is_array($records) && !empty($records)) {
                        $this->insertRecord($tableName, $records, $tempPath, $mapping, $dataOnly, $importSummary);
                    }
                } catch (\Exception $e) {
                    $importSummary['errors'][] = "Table {$tableName}: " . $e->getMessage();
                }
            }
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    











    public function dryRun(ImportLog $importLog, string $tempPath): array
    {
        $this->importLog = $importLog;
        $this->schemaCache = [];
        $this->tableExistsCache = [];
        $this->columnExistsCache = [];

        $allFiles = collect(File::files($tempPath . '/data'))
            ->keyBy(fn ($f) => $f->getFilenameWithoutExtension());

        $result = ['tables' => [], 'total_records' => 0];

        if ($this->detectScope($tempPath) === 'all') {
            foreach ($allFiles as $tableName => $file) {
                if ($this->isSkippedTable($tableName) || !$this->tableExists($tableName)) continue;

                $records = $this->readRecords($file->getRealPath());
                $stats   = ['insert' => 0, 'update' => 0, 'skip' => 0];

                foreach ($records as $record) {
                    $attributes = $this->filterColumns($tableName, $record);
                    $existing   = $this->fullRestoreExists($tableName, $attributes);
                    if (!$existing) {
                        $stats['insert']++;
                    } elseif ($importLog->overwrite_records && isset($attributes['id'])) {
                        $stats['update']++;
                    } else {
                        $stats['skip']++;
                    }
                    $result['total_records']++;
                }

                $result['tables'][$tableName] = $stats;
            }

            return $result;
        }

        foreach (ExportLog::EXPORT_TABLE_SEQUENCES as $tableName) {
            $backupFile = $allFiles->get($tableName);
            if (!$backupFile) continue;

            try {
                $fileData = json_decode(File::get($backupFile->getRealPath()), true);
                $records  = $fileData['records'] ?? $fileData;
                if (!is_array($records)) continue;

                $stats = ['insert' => 0, 'update' => 0, 'skip' => 0];
                $validColumns    = $this->getColumns($tableName);
                $uniqueIdentifier = $this->getUniqueIdentifier($tableName, $validColumns);

                foreach ($records as $record) {
                    if (!is_array($record)) continue;

                    $oldId      = $record['id'] ?? null;
                    $attributes = array_filter(
                        $record,
                        fn ($k) => in_array($k, $validColumns),
                        ARRAY_FILTER_USE_KEY
                    );
                    unset($attributes['id']);

                    $existingId = $this->findExistingRecordId($tableName, $attributes, $uniqueIdentifier, $oldId);

                    if ($existingId) {
                        if ($importLog->overwrite_records) {
                            $stats['update']++;
                        } else {
                            $stats['skip']++;
                        }
                    } else {
                        $stats['insert']++;
                    }

                    $result['total_records']++;
                }

                $result['tables'][$tableName] = $stats;
            } catch (\Exception $e) {
                $result['tables'][$tableName] = ['error' => $e->getMessage()];
            }
        }

        return $result;
    }

    
    
    

    
    private const SKIPPED_TABLES = [
        'migrations', 'jobs', 'job_batches', 'failed_jobs', 'sessions',
        'cache', 'cache_locks', 'export_logs', 'import_logs',
    ];

    private function isSkippedTable(string $table): bool
    {
        return in_array($table, self::SKIPPED_TABLES, true);
    }

    
    private function detectScope(string $tempPath): string
    {
        $manifest = $tempPath . '/manifest.json';
        if (File::exists($manifest)) {
            return json_decode(File::get($manifest), true)['export_scope'] ?? 'cms';
        }

        
        
        $known = array_merge(ExportLog::EXPORT_TABLE_SEQUENCES, ['media']);
        foreach (File::files($tempPath . '/data') as $file) {
            if (!in_array($file->getFilenameWithoutExtension(), $known, true)) {
                return 'all';
            }
        }

        return 'cms';
    }

    private function readRecords(string $path): array
    {
        $data    = json_decode(File::get($path), true);
        $records = $data['records'] ?? $data;

        return is_array($records) ? array_values(array_filter($records, 'is_array')) : [];
    }

    
    private function scopedColumns(string $table): array
    {
        return $this->schemaCache['scoped:' . $table] ??= DB::table('information_schema.columns')
            ->where('table_schema', DB::connection()->getDatabaseName())
            ->where('table_name', $table)
            ->selectRaw('column_name as name')
            ->pluck('name')
            ->all();
    }

    private function filterColumns(string $table, array $record): array
    {
        $columns    = $this->scopedColumns($table);
        $attributes = [];

        foreach ($record as $key => $value) {
            if (!in_array($key, $columns, true)) continue;
            $attributes[$key] = is_array($value) ? json_encode($value) : $value;
        }

        return $attributes;
    }

    private function fullRestoreExists(string $table, array $attributes): bool
    {
        if (isset($attributes['id'])) {
            return DB::table($table)->where('id', $attributes['id'])->exists();
        }

        
        return DB::table($table)->where(
            collect($attributes)->filter(fn ($v) => $v !== null)->all()
        )->exists();
    }

    private function runAllTables(string $tempPath, bool $dataOnly, array &$importSummary, array $onlyTables): void
    {
        $overwrite = $this->importLog->overwrite_records;

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        try {
            foreach (File::files($tempPath . '/data') as $file) {
                $table = $file->getFilenameWithoutExtension();

                if ($this->isSkippedTable($table) || !$this->tableExists($table)) continue;
                if (!empty($onlyTables) && !in_array($table, $onlyTables, true)) continue;

                try {
                    foreach ($this->readRecords($file->getRealPath()) as $record) {
                        $attributes = $this->filterColumns($table, $record);
                        if (empty($attributes)) continue;

                        if ($this->fullRestoreExists($table, $attributes)) {
                            if (!$overwrite || !isset($attributes['id'])) {
                                $importSummary['skipped'][$table] = ($importSummary['skipped'][$table] ?? 0) + 1;
                                continue;
                            }
                            $id = $attributes['id'];
                            unset($attributes['id']);
                            DB::table($table)->where('id', $id)->update($attributes);
                        } else {
                            DB::table($table)->insert($attributes);
                        }

                        $importSummary['tables'][$table] = ($importSummary['tables'][$table] ?? 0) + 1;
                    }
                } catch (\Exception $e) {
                    $importSummary['errors'][] = "Table {$table}: " . $e->getMessage();
                }
            }
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (!$dataOnly) {
            $this->restoreMediaFiles($tempPath . '/media', $overwrite, $importSummary);
        }
    }

    



    private function restoreMediaFiles(string $mediaDir, bool $overwrite, array &$importSummary): void
    {
        if (!File::isDirectory($mediaDir)) return;

        foreach (File::allFiles($mediaDir) as $file) {
            $relative = ltrim(substr($file->getPathname(), strlen($mediaDir)), '/');
            $dest     = storage_path('app/public/' . $relative);

            if (File::exists($dest) && !$overwrite) {
                $importSummary['media_skipped'] = ($importSummary['media_skipped'] ?? 0) + 1;
                continue;
            }

            File::ensureDirectoryExists(dirname($dest));
            File::copy($file->getPathname(), $dest);
            $importSummary['media_stats']['Files'] = ($importSummary['media_stats']['Files'] ?? 0) + 1;
        }
    }

    
    
    

    private function getColumns(string $tableName): array
    {
        return $this->schemaCache[$tableName] ??= Schema::getColumnListing($tableName);
    }

    private function tableExists(string $table): bool
    {
        
        
        return $this->tableExistsCache[$table] ??= DB::table('information_schema.tables')
            ->where('table_schema', DB::connection()->getDatabaseName())
            ->where('table_name', $table)
            ->exists();
    }

    private function columnExists(string $table, string $column): bool
    {
        $key = "{$table}.{$column}";
        return $this->columnExistsCache[$key] ??= Schema::hasColumn($table, $column);
    }

    
    
    

    private function insertRecord(
        string $tableName,
        array $records,
        string $tempPath,
        array &$mapping,
        bool $dataOnly,
        array &$importSummary
    ): void {
        $shouldOverwrite = $this->importLog->overwrite_records;

        foreach ($records as $record) {
            if (!is_array($record)) continue;

            $oldId        = $record['id'] ?? null;
            $validColumns = $this->getColumns($tableName);
            $attributes   = [];
            $nestedData   = [];

            foreach ($record as $key => $value) {
                if (in_array($key, $validColumns)) {
                    $attributes[$key] = (str_ends_with($key, '_id') && isset($mapping[$key][$value]))
                        ? $mapping[$key][$value]
                        : $value;
                } elseif (is_array($value)) {
                    $nestedData[$key] = $value;
                }
            }
            unset($attributes['id']);

            $uniqueIdentifier = $this->getUniqueIdentifier($tableName, $validColumns);
            $existingId       = $this->findExistingRecordId($tableName, $attributes, $uniqueIdentifier, $oldId);

            if ($existingId) {
                if (!$shouldOverwrite) continue;
                $newId = $this->handleUpdate($tableName, $existingId, $attributes);
            } else {
                $newId = $this->handleInsert($tableName, $attributes);
            }

            $importSummary['tables'][$tableName] = ($importSummary['tables'][$tableName] ?? 0) + 1;

            if ($oldId && $newId) {
                $mapping[Str::singular($tableName) . '_id'][$oldId] = $newId;
            }

            $this->processRecordMedia($tableName, $newId, $attributes, $tempPath, $dataOnly, $importSummary);
            $this->processNestedData($tableName, $newId, $nestedData, $tempPath, $mapping, $dataOnly, $importSummary);
        }
    }

    private function handleUpdate(string $tableName, int $existingId, array $attributes): int
    {
        if ($tableName === 'pages') {
            $sectionIds = DB::table('page_sections')->where('page_id', $existingId)->pluck('id');
            $fieldIds   = DB::table('page_section_fields')->whereIn('page_section_id', $sectionIds)->pluck('id');
            $itemIds    = DB::table('page_section_items')->whereIn('page_section_id', $sectionIds)->pluck('id');

            foreach (DB::table('field_data')->whereIn('page_section_field_id', $fieldIds)->pluck('id') as $fdId) {
                if ($model = FieldData::find($fdId)) {
                    $model->clearMediaCollection('section-items');
                    $model->clearMediaCollection('content_images');
                    $model->clearMediaCollection('page-images');
                }
            }

            foreach (DB::table('field_data')->whereIn('item_id', $itemIds)->pluck('id') as $fdId) {
                if ($model = FieldData::find($fdId)) {
                    $model->clearMediaCollection('section-items');
                }
            }

            DB::table('field_data')->whereIn('page_section_field_id', $fieldIds)->delete();
            DB::table('field_data')->whereIn('item_id', $itemIds)->delete();
            DB::table('page_section_items')->whereIn('page_section_id', $sectionIds)->delete();
            DB::table('page_section_fields')->whereIn('page_section_id', $sectionIds)->delete();
            DB::table('page_sections')->where('page_id', $existingId)->delete();
            DB::table('pages')->where('id', $existingId)->delete();

            return DB::table('pages')->insertGetId($attributes);
        }

        DB::table($tableName)->where('id', $existingId)->update($attributes);
        return $existingId;
    }

    private function handleInsert(string $tableName, array $attributes): int
    {
        return DB::table($tableName)->insertGetId($attributes);
    }

    private function findExistingRecordId(
        string $tableName,
        array $attributes,
        ?string $uniqueIdentifier,
        mixed $oldId
    ): ?int {
        if ($uniqueIdentifier && isset($attributes[$uniqueIdentifier])) {
            return DB::table($tableName)->where($uniqueIdentifier, $attributes[$uniqueIdentifier])->value('id');
        }

        if ($oldId) {
            return DB::table($tableName)->where('id', $oldId)->value('id');
        }

        return null;
    }

    private function processRecordMedia(
        string $tableName,
        ?int $newId,
        array $attributes,
        string $tempPath,
        bool $dataOnly,
        array &$importSummary
    ): void {
        if ($dataOnly || !$newId || $tableName !== 'field_data') return;

        if (isset($attributes['value']) && str_starts_with($attributes['value'], 'media/')) {
            $modelClass = $this->processSpatieMedia($newId, $attributes['value'], $tempPath);
            if ($modelClass) {
                $importSummary['media_stats'][$modelClass] = ($importSummary['media_stats'][$modelClass] ?? 0) + 1;
            }
        }
    }

    private function processNestedData(
        string $tableName,
        ?int $newId,
        array $nestedData,
        string $tempPath,
        array &$mapping,
        bool $dataOnly,
        array &$importSummary
    ): void {
        foreach ($nestedData as $childTable => $childRecords) {
            if (!$this->tableExists($childTable)) continue;

            $foreignKey = $this->resolveForeignKey($tableName, $childTable);
            if (!$foreignKey || !$newId) continue;

            $preparedChildren = collect($childRecords)->map(function ($child) use ($foreignKey, $newId) {
                $child[$foreignKey] = $newId;
                return $child;
            })->toArray();

            $this->insertRecord($childTable, $preparedChildren, $tempPath, $mapping, $dataOnly, $importSummary);
        }
    }

    private function processSpatieMedia(int $fieldDataId, string $relativeZipPath, string $tempPath): ?string
    {
        try {
            $fieldDataRecord = DB::table('field_data')->find($fieldDataId);
            if (!$fieldDataRecord) return null;

            $fullSourcePath = $this->resolveMediaFilePath($tempPath, $relativeZipPath);
            if (!$fullSourcePath || !File::exists($fullSourcePath)) return null;

            if ($fieldDataRecord->item_id) {
                $model      = FieldData::find($fieldDataId);
                $collection = 'section-items';
            } else {
                $model      = PageSectionField::find($fieldDataRecord->page_section_field_id);
                $collection = 'page-images';
            }

            if (!$model) return null;

            $media = $model->addMedia($fullSourcePath)
                ->preservingOriginal()
                ->toMediaCollection($collection);

            DB::table('field_data')
                ->where('id', $fieldDataId)
                ->update(['value' => asset($media->getUrl())]);

            return class_basename($model);
        } catch (\Exception $e) {
            Log::error("Media Import Error for field_data#{$fieldDataId}: " . $e->getMessage());
            return null;
        }
    }

    private function resolveMediaFilePath(string $tempPath, string $relativeZipPath): ?string
    {
        $direct = rtrim($tempPath, '/') . '/' . ltrim($relativeZipPath, '/');
        if (File::exists($direct)) return $direct;

        foreach (File::directories($tempPath) as $dir) {
            $path = $dir . '/' . ltrim($relativeZipPath, '/');
            if (File::exists($path)) return $path;
        }

        return null;
    }

    private function resolveForeignKey(string $parentTable, string $childTable): ?string
    {
        $parts       = explode('_', $parentTable);
        $fullSingular  = Str::singular($parentTable) . '_id';
        $shortSingular = Str::singular(end($parts)) . '_id';

        if ($this->columnExists($childTable, $fullSingular)) return $fullSingular;
        if ($this->columnExists($childTable, $shortSingular)) return $shortSingular;

        return null;
    }

    private function getUniqueIdentifier(string $tableName, array $columns): ?string
    {
        
        if ($tableName === 'field_data') return null;
        if (in_array('slug', $columns)) return 'slug';
        if (in_array('field_name', $columns)) return 'field_name';
        return null;
    }
}
