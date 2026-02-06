<?php
declare(strict_types=1);
namespace App\Commands;

use Illuminate\Console\Scheduling\Schedule;
use LaravelZero\Framework\Commands\Command;
use function Laravel\Prompts\select;
use App\Models\Category;
use App\Models\Variety;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\DeletedTransaction;
use Illuminate\Support\Facades\DB;

class MenuCommand extends Command
{
    public Category $category;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:menu-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'menampilkan Menu pada pengguna';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $title = "Selamat di Applikasi Kami\nSilahkan Pilih Menu Berikut :";
        $options = [
            "Pilihan 1: Transaksi Pembelian Barang",
            "Pilihan 2: Daftar Kategori Barang",
            "Pilihan 3: Tambah Kategori Barang",
            "Pilihan 4: Ubah Kategori Barang",
            "Pilihan 5: Hapus Kategori Barang",
            "Pilihan 6: Daftar Jenis Barang",
            "Pilihan 7: Tambah Jenis Barang",
            "Pilihan 8: Ubah Jenis Barang",
            "Pilihan 9: Hapus Jenis Barang",
            "Pilihan 10: Daftar Barang",
            "Pilihan 11: Tambah Barang",
            "Pilihan 12: Ubah Barang",
            "Pilihan 13 : Hapus Barang",
            "Pilihan 14: Daftar Penjualan",
            "Pilihan 15: Hapus Penjualan",
            "Pilihan 16: Bersihkan Penjualan (Produk Terhapus)",
            "Pilihan 17: Daftar Penjualan Terhapus",
        ];

        $option = $this->menu($title, $options)
            ->setForegroundColour("green")
            ->setBackgroundColour("black")
            ->setWidth(200)
            ->setPadding(10)
            ->setMargin(5)
            ->setExitButtonText("Abort")
            ->setTitleSeparator("*-")
            ->open();

        if ($option === 0) {
            $this->handleTransaction();
        } else if ($option == 1) {
            $this->info("Anda Memilih Pilihan : {$option} Daftar Kategori Barang");
            foreach (Category::all() as $category) {
                $this->line("Kode : {$category->code} | Nama : {$category->name}");
            }
        } else if ($option == 2) {
            $this->info("Anda Memilih Pilihan : {$option} Tambah Kategori Barang");
            $category = new Category();
            $category->code = (int)$this->ask("Masukkan Kode Kategori : ");
            $category->name = $this->ask("Masukkan Nama Kategori : ");
            if ($category->save()) {
                $this->notify("Success", "data berhasil disimpan");
            } else {
                $this->notify("Failed", "data gagal disimpan");
            }

        } else if ($option == 3) {
            $this->info("Anda Memilih Pilihan : {$option} Ubah Kategori Barang");
            $code = (int)$this->ask("Masukkan Kode Kategori yang akan diubah : ");
            $category = Category::where('code', $code)->first();
            $category->code = (int)$this->ask("Masukkan Kode Kategori : ");
            $category->name = $this->ask("Masukkan Nama Kategori : ");
            if ($category->save()) {
                $this->notify("Success", "data berhasil diubah");
            } else {
                $this->notify("Failed", "data gagal diubah");
            }
        } else if ($option == 4) {
            $this->info("Anda Memilih Pilihan : {$option} Hapus Kategori Barang");
            $code = (int)$this->ask("Masukkan Kode Kategori yang akan dihapus : ");
            $category = Category::where('code', $code)->first();
            if ($category->delete()) {
                $this->notify("Success", "data berhasil dihapus");
            } else {
                $this->notify("Failed", "data gagal dihapus");
            }
        } else if ($option == 5) {
            $this->info("Anda Memilih Pilihan : {$option} Daftar Jenis Barang");
            $headers = ['kode', 'nama', 'dibuat', 'diubah'];
            $data = Variety::all()->map(function ($item) {
                return [
                    'kode' => $item->code,
                    'nama' => $item->name,
                    'dibuat' => $item->created_at,
                    'diubah' => $item->updated_at,
                ];
            })->toArray();
            $this->table($headers, $data);
        } else if ($option == 6) {
            $this->info("Anda Memilih Pilihan : {$option} Tambah Jenis Barang");
            $variety = new Variety();
            $variety->code = (int)$this->ask("Masukkan Kode Jenis : ");
            $variety->name = $this->ask("Masukkan Nama Jenis : ");
            if ($variety->save()) {
                $this->notify("Success", "data berhasil disimpan");
            } else {
                $this->notify("Failed", "data gagal disimpan");
            }
        } else if ($option == 7) {
            $this->info("Anda Memilih Pilihan : {$option} Ubah Jenis Barang");
            $code = (int)$this->ask("Masukkan Kode Jenis yang akan diubah : ");
            $variety = Variety::where('code', $code)->first();
            $variety->code = (int)$this->ask("Masukkan Kode Jenis : ");
            $variety->name = $this->ask("Masukkan Nama Jenis : ");
            if ($variety->save()) {
                $this->notify("Success", "data berhasil diubah");
            } else {
                $this->notify("Failed", "data gagal diubah");
            }
        } else if ($option == 8) {
            $this->info("Anda Memilih Pilihan : {$option} Hapus Jenis Barang");
            $code = (int)$this->ask("Masukkan Kode Jenis yang akan dihapus : ");
            $variety = Variety::where('code', $code)->first();
            if ($variety->delete()) {
                $this->notify("Success", "data berhasil dihapus");
            } else {
                $this->notify("Failed", "data gagal dihapus");
            }

        } else if ($option == 9) {
            $this->info("Anda Memilih Pilihan : {$option} Daftar Barang");
            try {
                $headers = ['kode', 'nama', 'harga', 'stok', 'kategori', 'jenis','dibuat', 'diubah'];
                $data = Product::all()->map(function ($item) {
                    return [
                        'kode' => $item->code ?? '-',
                        'nama' => $item->name ?? '-',
                        'harga' => $item->price ? 'Rp ' . number_format($item->price, 0, ',', '.') : '-',
                        'stok' => $item->stock ?? 0,
                        'kategori' => $item->category?->name ?? '-',
                        'jenis' => $item->variety?->name ?? '-',
                        'dibuat' => $item->created_at?->toDateTimeString() ?? '-',
                        'diubah' => $item->updated_at?->toDateTimeString() ?? '-',
                    ];
                })->toArray();
                $this->table($headers, $data);
            } catch (\Throwable $e) {
                $this->error("Terjadi error saat menampilkan daftar barang: " . $e->getMessage());
            }
        } else if ($option == 10) {
            $product = new Product();
            $this->info("Anda Memilih Pilihan : {$option} Tambah Barang");
            $categories = Category::all()->pluck('name', 'id')->toArray();
            $product->category_id = select(
                label: 'Pilih Kategori Barang:',
                options: $categories,
            );

            $varieties = Variety::all()->pluck('name', 'id')->toArray();
            $product->variety_id = select(
                label: 'Pilih Kategori Barang:',
                options: $varieties,
            );

            $product->code = (int)$this->ask("Masukkan Kode Barang : ");
            $product->name = $this->ask("Masukkan Nama Barang : ");
            $product->price = (int)$this->ask("Masukkan Harga Barang (Rp) : ");
            $product->stock = (int)$this->ask("Masukkan Stok Barang : ");
            if ($product->save()) {
                $this->notify("Success", "data berhasil disimpan");
            } else {
                $this->notify("Failed", "data gagal disimpan");
            }

        } else if ($option == 11) {
            $this->info("Anda Memilih Pilihan : {$option} Ubah Barang");
            $code = (int)$this->ask("Masukkan Kode Barang yang akan diubah : ");
            $product = Product::where('code', $code)->first();

            if (!$product) {
                $this->error("Barang dengan kode {$code} tidak ditemukan.");
            } else {
                $this->info("Data Barang Saat Ini:");
                $this->line("Nama: {$product->name}");
                $this->line("Harga: Rp " . number_format($product->price, 0, ',', '.'));
                $this->line("Stok: {$product->stock}");

                $categories = Category::all()->pluck('name', 'id')->toArray();
                $product->category_id = select(
                    label: 'Pilih Kategori Baru (atau tetap):',
                    options: $categories,
                    default: $product->category_id
                );

                $varieties = Variety::all()->pluck('name', 'id')->toArray();
                $product->variety_id = select(
                    label: 'Pilih Jenis Baru (atau tetap):',
                    options: $varieties,
                    default: $product->variety_id
                );

                $product->code = (int)$this->ask("Masukkan Kode Barang Baru : ", (string)$product->code);
                $product->name = $this->ask("Masukkan Nama Barang Baru : ", $product->name);
                $product->price = (int)$this->ask("Masukkan Harga Barang Baru (Rp) : ", (string)$product->price);
                $product->stock = (int)$this->ask("Masukkan Stok Barang Baru : ", (string)$product->stock);

                if ($product->save()) {
                    $this->notify("Success", "data berhasil diubah");
                } else {
                    $this->notify("Failed", "data gagal diubah");
                }
            }
        } else if ($option == 12) {
            $this->info("Anda Memilih Pilihan : {$option} Hapus Barang");
            $code = (int)$this->ask("Masukkan Kode Barang yang akan dihapus : ");
            $product = Product::where('code', $code)->first();

            if (!$product) {
                $this->error("Barang dengan kode {$code} tidak ditemukan.");
            } else {
                if ($this->confirm("Apakah Anda yakin ingin menghapus barang: {$product->name}?", false)) {
                    if ($product->delete()) {
                        $this->notify("Success", "data berhasil dihapus");
                    } else {
                        $this->notify("Failed", "data gagal dihapus");
                    }
                }
            }
        } else if ($option == 13) {
            $this->handleListSales();
        } else if ($option == 14) {
            $this->handleDeleteSale();
        } else if ($option == 15) {
            $this->handleCleanupSales();
        } else if ($option == 16) {
            $this->handleListDeletedSales();
        } else {
            $this->info("Terimakasih telah menggunakan applikasi kami.");
        }
    }

    /**
     * Handle transaction process with Cart
     */
    private function handleTransaction()
    {
        $this->info("=== Transaksi Pembelian Barang ===\n");
        $cart = [];
        $totalTransaction = 0;

        while (true) {
            $products = Product::where('stock', '>', 0)->get();
            if ($products->isEmpty()) {
                $this->error("Tidak ada barang yang tersedia dengan stok cukup.");
                break;
            }

            $productOptions = [];
            foreach ($products as $product) {
                $productOptions[$product->id] = "{$product->name} (Stok: {$product->stock})";
            }

            $selectedProductId = select(
                label: "Pilih Barang (Pilih 'Selesai' jika sudah):",
                options: array_merge($productOptions, ['finish' => '>>>> SELESAI & BAYAR <<<<', 'cancel' => 'Batal Transaksi']),
            );

            if ($selectedProductId === 'finish') {
                if (empty($cart)) {
                    $this->warn("Keranjang masih kosong!");
                    continue;
                }
                break;
            }

            if ($selectedProductId === 'cancel') {
                if ($this->confirm("Batalkan seluruh transaksi?", true)) {
                    $this->info("Transaksi dibatalkan.");
                    return;
                }
                continue;
            }

            $product = Product::find($selectedProductId);
            $price = (int)$this->ask("Harga untuk {$product->name} (Rp):", (string)$product->price);
            $maxStock = $product->stock;
            $quantity = (int)$this->ask("Jumlah yang dibeli (Maks {$maxStock}):");

            if ($quantity <= 0 || $quantity > $maxStock) {
                $this->error("Jumlah tidak valid atau melebihi stok!");
                continue;
            }

            $subtotal = $price * $quantity;
            $cart[] = [
                'product' => $product,
                'price' => $price,
                'quantity' => $quantity,
                'subtotal' => $subtotal
            ];
            $totalTransaction += $subtotal;

            $this->info("Berhasil ditambahkan ke keranjang: {$product->name} x {$quantity}");
            
            // Tampilkan ringkasan keranjang sementara
            $this->line("--------------------------------");
            foreach ($cart as $item) {
                $this->line("- {$item['product']->name} x {$item['quantity']} = Rp " . number_format($item['subtotal'], 0, ',', '.'));
            }
            $this->info("Total Sementara: Rp " . number_format($totalTransaction, 0, ',', '.'));
            $this->line("--------------------------------\n");
        }

        // Finalisasi Transaksi
        $transactionNumber = 'TRX-' . strtoupper(substr(md5(uniqid((string)rand(), true)), 0, 8));
        
        try {
            DB::transaction(function () use ($transactionNumber, $totalTransaction, $cart) {
                $transaction = Transaction::create([
                    'transaction_number' => $transactionNumber,
                    'total_amount' => $totalTransaction,
                ]);

                foreach ($cart as $item) {
                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $item['product']->id,
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    // Kurangi stok
                    $item['product']->stock -= $item['quantity'];
                    $item['product']->save();
                }
            });

            $this->printReceipt([
                'transaction_number' => $transactionNumber,
                'date' => date('d-m-Y H:i'),
                'items' => $cart,
                'total' => $totalTransaction,
            ]);
            
            $this->info("\n✓ Transaksi Berhasil Disimpan!");
        } catch (\Throwable $e) {
            $this->error("Gagal menyimpan transaksi: " . $e->getMessage());
        }
        
        $this->ask("\nTekan Enter untuk kembali ke menu...");
    }

    /**
     * Handle cleanup of sales with deleted products
     */
    private function handleCleanupSales()
    {
        $this->info("=== Bersihkan Penjualan (Produk Terhapus) ===\n");
        
        // Temukan detail transaksi yang produknya sudah tidak ada
        $details = TransactionDetail::whereDoesntHave('product')->with('transaction')->get();

        if ($details->isEmpty()) {
            $this->info("Tidak ada data penjualan dengan produk terhapus.");
            $this->ask("\nTekan Enter untuk kembali ke menu...");
            return;
        }

        $this->warn("Ditemukan " . $details->count() . " item penjualan yang produknya sudah dihapus.");
        
        if ($this->confirm("Pindahkan data ini ke Daftar Penjualan Terhapus?", true)) {
            try {
                DB::transaction(function () use ($details) {
                    foreach ($details as $detail) {
                        DeletedTransaction::create([
                            'transaction_number' => $detail->transaction->transaction_number ?? 'N/A',
                            'product_code' => 'N/A',
                            'product_name' => 'Produk Terhapus (Cleaned)',
                            'price' => $detail->price,
                            'quantity' => $detail->quantity,
                            'subtotal' => $detail->subtotal,
                            'transaction_created_at' => $detail->transaction->created_at ?? now(),
                        ]);
                        
                        $detail->delete();
                    }
                    
                    // Bersihkan transaksi yang tidak punya detail lagi
                    Transaction::doesntHave('details')->delete();
                });
                
                $this->notify("Success", "Data berhasil dibersihkan.");
            } catch (\Throwable $e) {
                $this->error("Gagal membersihkan data: " . $e->getMessage());
            }
        }
        
        $this->ask("\nTekan Enter untuk kembali ke menu...");
    }
    
    /**
     * Handle list sales
     */
    private function handleListSales()
    {
        $this->info("=== Daftar Penjualan ===\n");
        $transactions = Transaction::with('details.product')->orderBy('created_at', 'desc')->get();
        
        if ($transactions->isEmpty()) {
            $this->warn("Belum ada data penjualan.");
            $this->ask("\nTekan Enter untuk kembali ke menu...");
            return;
        }
        
        $headers = ['No. Transaksi', 'Barang', 'Harga', 'Jml', 'Total', 'Tanggal'];
        $data = [];
        
        foreach ($transactions as $trx) {
            foreach ($trx->details as $index => $detail) {
                $data[] = [
                    'No. Transaksi' => ($index === 0) ? $trx->transaction_number : '',
                    'Barang' => $detail->product?->name ?? '<fg=red>Produk Terhapus</>',
                    'Harga' => 'Rp ' . number_format($detail->price, 0, ',', '.'),
                    'Jml' => $detail->quantity,
                    'Total' => 'Rp ' . number_format($detail->subtotal, 0, ',', '.'),
                    'Tanggal' => ($index === 0) ? $trx->created_at->format('d-m-Y H:i') : '',
                ];
            }
            // Add a separator line for readability if multi-item
            if ($trx->details->count() > 1) {
                $data[] = ['No. Transaksi' => '---', 'Barang' => '---', 'Harga' => '---', 'Jml' => '---', 'Total' => '---', 'Tanggal' => '---'];
            }
        }
        
        $this->table($headers, $data);
        $this->ask("\nTekan Enter untuk kembali ke menu...");
    }

    /**
     * Handle delete sale (move to deleted_transactions)
     */
    private function handleDeleteSale()
    {
        $this->info("=== Hapus Penjualan ===\n");
        $transactionNumber = $this->ask("Masukkan Nomor Transaksi yang akan dihapus: ");
        
        $transaction = Transaction::where('transaction_number', $transactionNumber)->with('details.product')->first();
        
        if (!$transaction) {
            $this->error("Transaksi dengan nomor {$transactionNumber} tidak ditemukan.");
            $this->ask("\nTekan Enter untuk kembali ke menu...");
            return;
        }
        
        $this->info("Data Transaksi:");
        foreach ($transaction->details as $detail) {
            $this->line("- " . ($detail->product?->name ?? 'Produk Terhapus') . " (" . $detail->quantity . " pcs)");
        }
        $this->line("Total: Rp " . number_format($transaction->total_amount, 0, ',', '.'));

        if ($this->confirm("Apakah Anda yakin ingin menghapus transaksi ini? Data akan dipindahkan ke folder terhapus.", false)) {
            try {
                DB::transaction(function () use ($transaction) {
                    foreach ($transaction->details as $detail) {
                        DeletedTransaction::create([
                            'transaction_number' => $transaction->transaction_number,
                            'product_code' => $detail->product?->code ?? 'N/A',
                            'product_name' => $detail->product?->name ?? 'Produk Terhapus',
                            'price' => $detail->price,
                            'quantity' => $detail->quantity,
                            'subtotal' => $detail->subtotal,
                            'transaction_created_at' => $transaction->created_at,
                        ]);
                    }
                    
                    $transaction->details()->delete();
                    $transaction->delete();
                });
                
                $this->notify("Success", "Transaksi berhasil dihapus.");
            } catch (\Throwable $e) {
                $this->error("Gagal menghapus transaksi: " . $e->getMessage());
            }
        }
        
        $this->ask("\nTekan Enter untuk kembali ke menu...");
    }

    /**
     * Handle list deleted sales
     */
    private function handleListDeletedSales()
    {
        $this->info("=== Daftar Penjualan Terhapus ===\n");
        $deleted = DeletedTransaction::orderBy('deleted_at', 'desc')->get();
        
        if ($deleted->isEmpty()) {
            $this->warn("Belum ada data penjualan yang dihapus.");
            $this->ask("\nTekan Enter untuk kembali ke menu...");
            return;
        }
        
        $headers = ['No. Trx', 'Nama Barang', 'Harga', 'Jumlah', 'Total', 'Dibuat', 'Dihapus'];
        $data = $deleted->map(function ($item) {
            return [
                'No. Trx' => $item->transaction_number,
                'Nama Barang' => $item->product_name,
                'Harga' => 'Rp ' . number_format($item->price, 0, ',', '.'),
                'Jumlah' => $item->quantity,
                'Total' => 'Rp ' . number_format($item->subtotal, 0, ',', '.'),
                'Dibuat' => $item->transaction_created_at->format('d/m/Y H:i'),
                'Dihapus' => $item->deleted_at->format('d/m/Y H:i'),
            ];
        })->toArray();
        
        $this->table($headers, $data);
        $this->ask("\nTekan Enter untuk kembali ke menu...");
    }
    
    /**
     * Print receipt for multiple items
     */
    private function printReceipt($data)
    {
        $width = 45;
        $separator = str_repeat('=', $width);
        $dashedSeparator = str_repeat('-', $width);
        
        $this->newLine(2);
        $this->line($separator);
        $this->info($this->centerText('SHERINA MART', $width));
        $this->line($this->centerText('Jl. Baji Pammuji No. 22', $width));
        $this->line($this->centerText('Telp: 0888-0438-0504', $width));
        $this->line($separator);
        
        $this->line("Tgl: " . $data['date']);
        $this->line("No : " . $data['transaction_number']);
        $this->line($dashedSeparator);
        
        foreach ($data['items'] as $item) {
            $name = strtoupper($item['product']->name);
            $this->line($name);
            $priceQty = number_format($item['price'], 0, ',', '.') . " x " . $item['quantity'];
            $subtotal = "Rp " . number_format($item['subtotal'], 0, ',', '.');
            
            // Align subtotal to the right
            $padding = $width - strlen($priceQty) - strlen($subtotal);
            $this->line($priceQty . str_repeat(' ', max(0, $padding)) . $subtotal);
        }
        
        $this->line($dashedSeparator);
        $totalLabel = "TOTAL BAYAR:";
        $totalValue = "Rp " . number_format($data['total'], 0, ',', '.');
        $paddingTotal = $width - strlen($totalLabel) - strlen($totalValue);
        $this->line("<fg=green;options=bold>{$totalLabel}" . str_repeat(' ', max(0, $paddingTotal)) . "{$totalValue}</>");
        $this->line($separator);
        
        $this->line($this->centerText('Terima Kasih Telah Berbelanja!', $width));
        $this->line($this->centerText('Kasir: Risnahandayani', $width));
        $this->line($separator);
    }
    
    /**
     * Center text in given width
     */
    private function centerText($text, $width)
    {
        $padding = ($width - strlen($text)) / 2;
        return str_repeat(' ', (int)$padding) . $text;
    }

    /**
     * Define the command's schedule.
     */
    public function schedule(Schedule $schedule): void
    {
        // $schedule->command(static::class)->everyMinute();
    }
}
