<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use App\Models\Table;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * QR Landing — called when customer scans QR code on table.
     */
    public function qrLanding(Request $request, string $restaurant_slug, Table $table)
    {
        $restaurant = Restaurant::where('slug', $restaurant_slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Verify table belongs to this restaurant
        if ($table->restaurant_id !== $restaurant->id) {
            abort(404, 'Table not found for this restaurant.');
        }

        // Store in session
        session([
            'restaurant_id' => $restaurant->id,
            'restaurant_slug' => $restaurant->slug,
            'table_id' => $table->id,
            'table_number' => $table->table_number,
        ]);

        return redirect()->route('customer.menu', ['restaurant_slug' => $restaurant->slug]);
    }
}
