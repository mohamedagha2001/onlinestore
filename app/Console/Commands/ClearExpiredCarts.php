<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Cart;
use App\Models\ProductVariant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schedule;

class ClearExpiredCarts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cart:clear-expired';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear cart items older than 1 hours';



// php artisan schedule:work

     
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expired = Carbon::now()->subHours(2);
        $cartsItems = Cart::where('created_at', '<', $expired)->get();

        foreach ($cartsItems as $item) {
            if ($item->variant_id && $item->quantity) {
                ProductVariant::where('id',$item->variant_id)
                ->increment('stock', $item->quantity);
            }

            $item->delete();
        }
        $this->info('Expired carts cleared.');
    }
}
