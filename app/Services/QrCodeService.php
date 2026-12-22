<?php

namespace App\Services;

use App\Models\Restaurant;
use App\Models\Table;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeService
{
    /**
     * Generate QR code SVG for a table.
     */
    public function generateForTable(Table $table): string
    {
        $url = $table->qr_url;

        return QrCode::format('svg')
            ->size(300)
            ->color(255, 107, 0) // Orange accent
            ->backgroundColor(15, 15, 15) // Dark background
            ->margin(2)
            ->generate($url);
    }

    /**
     * Generate QR code as PNG for download.
     */
    public function generatePngForTable(Table $table): string
    {
        $url = $table->qr_url;

        return QrCode::format('png')
            ->size(500)
            ->margin(2)
            ->generate($url);
    }

    /**
     * Generate printable HTML for a single table QR.
     */
    public function generatePrintableHtml(Table $table, Restaurant $restaurant): string
    {
        $qrSvg = $this->generateForTable($table);

        return view('qr.printable', [
            'qrSvg' => $qrSvg,
            'table' => $table,
            'restaurant' => $restaurant,
        ])->render();
    }

    /**
     * Generate bulk printable HTML for all tables.
     */
    public function generateBulkPrintableHtml(Restaurant $restaurant): string
    {
        $tables = $restaurant->tables()->where('status', '!=', 'inactive')->get();
        $qrData = [];

        foreach ($tables as $table) {
            $qrData[] = [
                'qrSvg' => $this->generateForTable($table),
                'table' => $table,
            ];
        }

        return view('qr.bulk-printable', [
            'qrData' => $qrData,
            'restaurant' => $restaurant,
        ])->render();
    }
}
