<?php

namespace App\Imports;

use App\Models\FieldData;
use App\Models\PageSectionItem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileCannotBeAdded;

class FieldDataImport implements ToCollection, WithHeadingRow
{
    protected $fieldMap;
    protected $sectionId;
    protected $totalImported = 0;

    public function __construct(array $fieldMap, int $sectionId)
    {
        $this->fieldMap = $fieldMap;
        $this->sectionId = $sectionId;
    }

    public function collection(Collection $rows)
    {
        $currentMaxOrder = PageSectionItem::where('page_section_id', $this->sectionId)->max('order') ?? 0;

        DB::beginTransaction();
        try {
            foreach ($rows as $row) {
                $item = PageSectionItem::create([
                    'page_section_id' => $this->sectionId,
                    'order' => ++$currentMaxOrder,
                ]);

                foreach ($this->fieldMap as $csvHeader => $fieldData) {
                    $csvKey = strtolower(str_replace(' ', '_', $csvHeader));

                    if (!$row->has($csvKey)) continue;

                    $csvValue = $row[$csvKey];
                    $dbFieldType = $fieldData['type'];
                    $finalValue = $csvValue;

                    if ($dbFieldType === 'image' && $fieldData['download_media'] == 1 && !empty($csvValue)) {
                        $finalValue = '';
                        if (filter_var($csvValue, FILTER_VALIDATE_URL)) {
                            try {
                                $mediaItem = $item->addMediaFromUrl($csvValue)
                                    ->toMediaCollection('section-items');
                                $finalValue = $mediaItem->file_name;
                            } catch (FileCannotBeAdded $e) {
                                Log::warning("CSV image import skipped: {$csvValue} — " . $e->getMessage());
                                $finalValue = '';
                            }
                        }
                    }

                    $item->fieldData()->create([
                        'page_section_field_id' => $fieldData['id'],
                        'value' => $finalValue ?? '',
                    ]);
                }

                $this->totalImported++;
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception("Import failed on row " . ($this->totalImported + 1) . ": " . $e->getMessage());
        }
    }

    public function getImportedCount(): int
    {
        return $this->totalImported;
    }
}
