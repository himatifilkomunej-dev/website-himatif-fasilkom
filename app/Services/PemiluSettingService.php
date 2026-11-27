<?php

namespace App\Services;

use App\Models\PageContent;
use Carbon\Carbon;

class PemiluSettingService
{
    public const SLUG = 'pemilu-settings';

    /**
     * Default values for Pemilu settings.
     */
    public function defaults(): array
    {
        return [
            'tahun' => '2026',
            'tema' => 'Mewujudkan Kepemimpinan Berintegritas, Visioner, dan Kolaboratif untuk Teknologi Informasi',
            'campaign' => config('election.campaign', '2026-11-24 08:00:00'),
            'start' => config('election.start', '2026-11-30 08:00:00'),
            'end' => config('election.end', '2026-11-30 15:00:00'),
        ];
    }

    /**
     * Retrieve Pemilu settings with safe defaults.
     */
    public function getSettings(): array
    {
        $defaults = $this->defaults();

        try {
            $record = PageContent::where('slug', self::SLUG)->first();
            if (!$record) {
                return $defaults;
            }

            $data = json_decode($record->data, true) ?? [];

            return [
                'tahun' => $data['tahun']['content'] ?? $defaults['tahun'],
                'tema' => $data['tema']['content'] ?? $defaults['tema'],
                'campaign' => $data['campaign']['content'] ?? $defaults['campaign'],
                'start' => $data['start']['content'] ?? $defaults['start'],
                'end' => $data['end']['content'] ?? $defaults['end'],
            ];
        } catch (\Throwable $e) {
            return $defaults;
        }
    }

    /**
     * Persist Pemilu settings into page_contents.
     */
    public function updateSettings(array $input): void
    {
        $payload = [
            'tahun' => [
                'name' => 'Tahun Pemilu',
                'type' => 'string',
                'content' => (string) $input['tahun'],
            ],
            'tema' => [
                'name' => 'Tema Pemilu',
                'type' => 'text',
                'content' => $input['tema'],
            ],
            'campaign' => [
                'name' => 'Mulai Kampanye',
                'type' => 'string',
                'content' => Carbon::parse($input['campaign'])->format('Y-m-d H:i:s'),
            ],
            'start' => [
                'name' => 'Mulai Voting',
                'type' => 'string',
                'content' => Carbon::parse($input['start'])->format('Y-m-d H:i:s'),
            ],
            'end' => [
                'name' => 'Selesai Voting',
                'type' => 'string',
                'content' => Carbon::parse($input['end'])->format('Y-m-d H:i:s'),
            ],
        ];

        $record = PageContent::where('slug', self::SLUG)->first();

        if (!$record) {
            $record = new PageContent();
            $record->slug = self::SLUG;
            $record->name = 'Pengaturan Pemilu';
            $record->photo_example = 'logo.png';
        }

        $record->data = json_encode($payload);
        $record->save();
    }
}
