<?php

namespace Database\Seeders;

use App\Enums\ClaimStatus;
use App\Enums\ItemLifecycleStatus;
use App\Enums\ItemType;
use App\Enums\VerificationStatus;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Claim;
use App\Models\Handover;
use App\Models\Item;
use App\Models\Location;
use App\Models\StorageLocation;
use App\Models\User;
use App\Notifications\ClaimReviewedNotification;
use App\Notifications\HandoverRecordedNotification;
use App\Notifications\ItemReceivedNotification;
use App\Notifications\ItemVerifiedNotification;
use App\Notifications\NewClaimSubmittedNotification;
use App\Notifications\NewItemSubmittedNotification;
use App\Notifications\NewRegistrationNotification;
use Illuminate\Database\Seeder;

class DemoWorkflowSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@lostfound.test')->firstOrFail();
        $satpam1 = User::query()->where('email', 'satpam@lostfound.test')->firstOrFail();
        $satpam2 = User::query()->where('email', 'satpam2@lostfound.test')->firstOrFail();

        $andi = User::query()->where('email', 'user@lostfound.test')->firstOrFail();
        $siti = User::query()->where('email', 'siti@lostfound.test')->firstOrFail();
        $budi = User::query()->where('email', 'budi@lostfound.test')->firstOrFail();
        $pendingUser = User::query()->where('email', 'pending@lostfound.test')->firstOrFail();

        $catElektronik = Category::query()->where('slug', 'elektronik')->firstOrFail();
        $catKtm = Category::query()->where('slug', 'kartu-identitas')->firstOrFail();
        $catDompet = Category::query()->where('slug', 'dompet')->firstOrFail();
        $catKunci = Category::query()->where('slug', 'kunci')->firstOrFail();
        $catTas = Category::query()->where('slug', 'tas')->firstOrFail();
        $catAksesori = Category::query()->where('slug', 'aksesori')->firstOrFail();

        $locFmipa = Location::query()->where('name', 'FMIPA')->firstOrFail();
        $locMipaTerpadu = Location::query()->where('name', 'MIPA Terpadu')->firstOrFail();
        $locPerpus = Location::query()->where('name', 'Perpustakaan')->firstOrFail();
        $locParkir = Location::query()->where('name', 'Area Parkir')->firstOrFail();
        $locKantin = Location::query()->where('name', 'Kantin')->firstOrFail();
        $locGedungKuliah = Location::query()->where('name', 'Gedung Perkuliahan')->firstOrFail();

        $posUtama = StorageLocation::query()->where('name', 'Pos Satpam Utama Gerbang Unila')->firstOrFail();
        $posFmipa = StorageLocation::query()->where('name', 'Pos Satpam FMIPA')->firstOrFail();
        $posPerpus = StorageLocation::query()->where('name', 'Pos Keamanan Perpustakaan')->firstOrFail();

        // 1. Lost item (approved, searching) - Andi
        $lostLaptop = Item::create([
            'user_id' => $andi->id,
            'category_id' => $catElektronik->id,
            'location_id' => $locPerpus->id,
            'latitude' => -5.364920,
            'longitude' => 105.243180,
            'location_detail' => 'Ruang baca lantai 2 UPT Perpustakaan Unila, meja dekat jendela barat',
            'type' => ItemType::Lost,
            'name' => 'Laptop ASUS Vivobook 14',
            'description' => 'Laptop ASUS warna silver tertinggal di ruang baca lantai 2 Perpustakaan setelah kuliah siang.',
            'secret_details' => 'Ada stiker lambang Linux di dekat touchpad dan goresan kecil di sudut kanan atas.',
            'event_date' => now()->subDays(3)->toDateString(),
            'verification_status' => VerificationStatus::Approved,
            'lifecycle_status' => ItemLifecycleStatus::Searching,
            'verified_by' => $satpam1->id,
            'verified_at' => now()->subDays(3)->addHour(),
        ]);

        // 2. Lost item (approved, searching) - Siti (akan cocok dengan dompet cokelat)
        $lostWallet = Item::create([
            'user_id' => $siti->id,
            'category_id' => $catDompet->id,
            'location_id' => $locKantin->id,
            'latitude' => -5.365380,
            'longitude' => 105.242760,
            'location_detail' => 'Area meja pujasera kantin tengah kampus Unila',
            'type' => ItemType::Lost,
            'name' => 'Dompet Kulit Warna Cokelat Tua',
            'description' => 'Dompet lipat kulit warna cokelat tua terjatuh di sekitar Kantin Kampus pada jam istirahat.',
            'secret_details' => 'Berisi kartu ATM BNI, foto keluarga kecil, dan struk parkir.',
            'event_date' => now()->subDays(2)->toDateString(),
            'verification_status' => VerificationStatus::Approved,
            'lifecycle_status' => ItemLifecycleStatus::Searching,
            'verified_by' => $satpam1->id,
            'verified_at' => now()->subDays(2)->addHour(),
        ]);

        // 3. Lost item (pending verification) - Budi
        $lostPending = Item::create([
            'user_id' => $budi->id,
            'category_id' => $catKtm->id,
            'location_id' => $locMipaTerpadu->id,
            'latitude' => -5.366120,
            'longitude' => 105.242950,
            'location_detail' => 'Koridor lantai 1 Gedung MIPA Terpadu dekat ruang lab komputer',
            'type' => ItemType::Lost,
            'name' => 'Kartu Tanda Mahasiswa Ilmu Komputer',
            'description' => 'KTM atas nama mahasiswa Ilmu Komputer hilang di sekitar koridor lantai 1 MIPA Terpadu.',
            'secret_details' => 'Disimpan dalam card holder transparan bertali biru.',
            'event_date' => now()->subDay()->toDateString(),
            'verification_status' => VerificationStatus::Pending,
            'lifecycle_status' => ItemLifecycleStatus::Searching,
        ]);

        // 4. Found item (pending verification) - Siti
        $foundPending = Item::create([
            'user_id' => $siti->id,
            'category_id' => $catAksesori->id,
            'location_id' => $locGedungKuliah->id,
            'latitude' => -5.364150,
            'longitude' => 105.244250,
            'location_detail' => 'Meja barisan depan ruang seminar GKU Unila',
            'type' => ItemType::Found,
            'name' => 'Kacamata Frame Hitam Kotak',
            'description' => 'Ditemukan kacamata frame hitam di meja paling depan ruang kuliah GKU.',
            'secret_details' => 'Kotak kacamata bertuliskan Optik Seis warna abu-abu.',
            'event_date' => now()->subDay()->toDateString(),
            'verification_status' => VerificationStatus::Pending,
            'lifecycle_status' => ItemLifecycleStatus::AwaitingDeposit,
        ]);

        // 5. Found item (approved, awaiting_deposit - NOT YET physically received) - Budi
        $foundAwaitingDeposit = Item::create([
            'user_id' => $budi->id,
            'category_id' => $catTas->id,
            'location_id' => $locFmipa->id,
            'latitude' => -5.366480,
            'longitude' => 105.243540,
            'location_detail' => 'Bangku taman sisi timur Dekanat FMIPA',
            'type' => ItemType::Found,
            'name' => 'Pouch Kabel & Powerbank',
            'description' => 'Menemukan pouch kain abu-abu berisi kabel USB-C dan powerbank di bangku taman FMIPA.',
            'secret_details' => 'Powerbank merk Anker warna putih 10.000mAh.',
            'event_date' => now()->subDays(2)->toDateString(),
            'verification_status' => VerificationStatus::Approved,
            'lifecycle_status' => ItemLifecycleStatus::AwaitingDeposit,
            'verified_by' => $satpam1->id,
            'verified_at' => now()->subDay(),
        ]);

        // 6. Found item (stored - AVAILABLE FOR CLAIM) - Budi found wallet
        $foundStoredWallet = Item::create([
            'user_id' => $budi->id,
            'category_id' => $catDompet->id,
            'location_id' => $locKantin->id,
            'latitude' => -5.365410,
            'longitude' => 105.242795,
            'location_detail' => 'Meja dekat pintu keluar Kantin Kampus Unila',
            'storage_location_id' => $posUtama->id,
            'inventory_code' => 'LF-202612-WLT01',
            'type' => ItemType::Found,
            'name' => 'Dompet Kulit Cokelat',
            'description' => 'Dompet kulit berwarna cokelat ditemukan di meja kantin dekat pintu keluar.',
            'secret_details' => 'Ada kartu identitas atas nama Siti dan dua lembar struk belanja.',
            'event_date' => now()->subDays(2)->toDateString(),
            'verification_status' => VerificationStatus::Approved,
            'lifecycle_status' => ItemLifecycleStatus::Stored,
            'verified_by' => $satpam1->id,
            'verified_at' => now()->subDays(2)->addMinutes(30),
            'received_by' => $satpam1->id,
            'received_at' => now()->subDays(2)->addHours(2),
        ]);

        // 7. Found item (stored - AVAILABLE FOR CLAIM, clean no claims yet) - Satpam direct report
        $foundStoredTumbler = Item::create([
            'user_id' => $satpam2->id,
            'category_id' => $catAksesori->id,
            'location_id' => $locMipaTerpadu->id,
            'latitude' => -5.366010,
            'longitude' => 105.243050,
            'location_detail' => 'Ruang seminar lantai 2 Gedung MIPA Terpadu',
            'storage_location_id' => $posFmipa->id,
            'inventory_code' => 'LF-202612-TMB02',
            'type' => ItemType::Found,
            'name' => 'Botol Minum Stainless Biru Navy',
            'description' => 'Botol minum stainless warna biru navy ditemukan petugas kebersihan di ruang seminar MIPA Terpadu.',
            'secret_details' => 'Terdapat inisial nama di bagian bawah tutup botol.',
            'event_date' => now()->subDays(4)->toDateString(),
            'verification_status' => VerificationStatus::Approved,
            'lifecycle_status' => ItemLifecycleStatus::Stored,
            'verified_by' => $satpam2->id,
            'verified_at' => now()->subDays(4),
            'received_by' => $satpam2->id,
            'received_at' => now()->subDays(4),
        ]);

        // 8. Found item (awaiting_pickup - has APPROVED claim)
        $foundAwaitingPickup = Item::create([
            'user_id' => $andi->id,
            'category_id' => $catElektronik->id,
            'location_id' => $locPerpus->id,
            'latitude' => -5.364860,
            'longitude' => 105.243240,
            'location_detail' => 'Bilik komputer lantai 1 UPT Perpustakaan Unila',
            'storage_location_id' => $posPerpus->id,
            'inventory_code' => 'LF-202612-TWS03',
            'type' => ItemType::Found,
            'name' => 'Earphone TWS Putih',
            'description' => 'Case dan earphone TWS putih ditemukan di bilik komputer Perpustakaan.',
            'secret_details' => 'Case memiliki pelindung silikon bening dengan retakan halus di engsel.',
            'event_date' => now()->subDays(5)->toDateString(),
            'verification_status' => VerificationStatus::Approved,
            'lifecycle_status' => ItemLifecycleStatus::AwaitingPickup,
            'verified_by' => $satpam1->id,
            'verified_at' => now()->subDays(5),
            'received_by' => $satpam1->id,
            'received_at' => now()->subDays(5)->addHour(),
        ]);

        // 9. Found item (handed_over - waiting user receipt confirmation)
        $foundHandedOver = Item::create([
            'user_id' => $siti->id,
            'category_id' => $catKunci->id,
            'location_id' => $locParkir->id,
            'latitude' => -5.365780,
            'longitude' => 105.243890,
            'location_detail' => 'Area parkir sepeda motor sebelah selatan Gedung Ilmu Komputer / FMIPA',
            'storage_location_id' => $posFmipa->id,
            'inventory_code' => 'LF-202612-KEY04',
            'type' => ItemType::Found,
            'name' => 'Kunci Motor Honda Vario',
            'description' => 'Satu set kunci motor Honda beserta remot ditemukan di Parkiran Motor FMIPA.',
            'secret_details' => 'Gantungan kunci karet bergambar karakter Doraemon.',
            'event_date' => now()->subDays(6)->toDateString(),
            'verification_status' => VerificationStatus::Approved,
            'lifecycle_status' => ItemLifecycleStatus::HandedOver,
            'verified_by' => $satpam2->id,
            'verified_at' => now()->subDays(6),
            'received_by' => $satpam2->id,
            'received_at' => now()->subDays(6)->addHour(),
        ]);

        // 10. Legacy lost item (resolved - intentionally without coordinates for backward compatibility verification)
        $lostUmbrella = Item::create([
            'user_id' => $andi->id,
            'category_id' => $catAksesori->id,
            'location_id' => $locFmipa->id,
            'type' => ItemType::Lost,
            'name' => 'Payung Lipat Hitam Otomatis',
            'description' => 'Payung lipat hitam tertinggal di selasar gedung FMIPA saat hujan sore.',
            'event_date' => now()->subDays(10)->toDateString(),
            'verification_status' => VerificationStatus::Approved,
            'lifecycle_status' => ItemLifecycleStatus::Resolved,
            'verified_by' => $satpam1->id,
            'verified_at' => now()->subDays(10),
        ]);

        $foundReturned = Item::create([
            'user_id' => $budi->id,
            'category_id' => $catAksesori->id,
            'location_id' => $locFmipa->id,
            'latitude' => -5.366340,
            'longitude' => 105.243610,
            'location_detail' => 'Selasar depan Dekanat FMIPA Universitas Lampung',
            'storage_location_id' => $posFmipa->id,
            'inventory_code' => 'LF-202611-UMB05',
            'type' => ItemType::Found,
            'name' => 'Payung Lipat Hitam',
            'description' => 'Payung lipat warna hitam polos ditemukan di selasar Dekanat FMIPA.',
            'secret_details' => 'Pegangan berbahan kayu gelap dengan tali pengait putih.',
            'event_date' => now()->subDays(9)->toDateString(),
            'verification_status' => VerificationStatus::Approved,
            'lifecycle_status' => ItemLifecycleStatus::Returned,
            'verified_by' => $satpam1->id,
            'verified_at' => now()->subDays(9),
            'received_by' => $satpam1->id,
            'received_at' => now()->subDays(9)->addHour(),
        ]);

        // Claims:
        // A. Pending claim on $foundStoredWallet by Siti (linked to $lostWallet)
        $pendingClaim = Claim::create([
            'item_id' => $foundStoredWallet->id,
            'user_id' => $siti->id,
            'lost_item_id' => $lostWallet->id,
            'ownership_description' => 'Dompet cokelat tersebut milik saya, di dalamnya terdapat kartu ATM BNI atas nama Siti Rahmawati serta foto keluarga kecil.',
            'status' => ClaimStatus::Pending,
        ]);

        // B. Rejected claim on $foundStoredTumbler by Andi
        $rejectedClaim = Claim::create([
            'item_id' => $foundStoredTumbler->id,
            'user_id' => $andi->id,
            'ownership_description' => 'Sepertinya botol minum ini milik saya karena warnanya biru tua.',
            'status' => ClaimStatus::Rejected,
            'reviewed_by' => $satpam2->id,
            'reviewed_at' => now()->subDays(3),
            'rejection_reason' => 'Inisial nama yang disebutkan pemohon tidak cocok dengan tanda di tutup botol.',
        ]);

        // C. Approved claim on $foundAwaitingPickup by Siti (awaiting pickup)
        $approvedClaim = Claim::create([
            'item_id' => $foundAwaitingPickup->id,
            'user_id' => $siti->id,
            'ownership_description' => 'TWS putih dengan pelindung silikon bening yang engselnya agak retak di sisi kanan. Nama Bluetooth terdeteksi "Siti-TWS".',
            'status' => ClaimStatus::Approved,
            'reviewed_by' => $satpam1->id,
            'reviewed_at' => now()->subDays(3),
            'pickup_information' => 'Ambil di Pos Keamanan Perpustakaan pada jam kerja (08.00-16.00 WIB) dengan membawa KTM asli.',
        ]);

        // D. Approved claim with Handover awaiting user confirmation ($foundHandedOver -> Andi)
        $handedOverClaim = Claim::create([
            'item_id' => $foundHandedOver->id,
            'user_id' => $andi->id,
            'ownership_description' => 'Kunci motor Honda Vario dengan remot keyless dan gantungan karet Doraemon warna biru.',
            'status' => ClaimStatus::Approved,
            'reviewed_by' => $satpam2->id,
            'reviewed_at' => now()->subDays(4),
            'pickup_information' => 'Ambil di Pos Satpam FMIPA dengan menunjukkan STNK motor terkait.',
        ]);

        $unconfirmedHandover = Handover::create([
            'item_id' => $foundHandedOver->id,
            'claim_id' => $handedOverClaim->id,
            'officer_id' => $satpam2->id,
            'recipient_id' => $andi->id,
            'storage_location_id' => $posFmipa->id,
            'handed_over_at' => now()->subHours(4),
            'notes' => 'STNK dan KTM penerima telah diperiksa dan sesuai.',
        ]);

        // E. Completed claim & confirmed handover ($foundReturned -> Andi)
        $completedClaim = Claim::create([
            'item_id' => $foundReturned->id,
            'user_id' => $andi->id,
            'lost_item_id' => $lostUmbrella->id,
            'ownership_description' => 'Payung lipat hitam otomatis dengan pegangan kayu gelap dan tali pengait putih.',
            'status' => ClaimStatus::Completed,
            'reviewed_by' => $satpam1->id,
            'reviewed_at' => now()->subDays(8),
            'pickup_information' => 'Ambil di Pos Satpam FMIPA.',
        ]);

        Handover::create([
            'item_id' => $foundReturned->id,
            'claim_id' => $completedClaim->id,
            'officer_id' => $satpam1->id,
            'recipient_id' => $andi->id,
            'storage_location_id' => $posFmipa->id,
            'handed_over_at' => now()->subDays(7),
            'recipient_confirmed_at' => now()->subDays(7)->addHours(2),
            'notes' => 'Barang diserahkan langsung kepada pemilik.',
        ]);

        // Seed realistic Notifications & Activity Logs
        $admin->notify(new NewRegistrationNotification($pendingUser));
        $satpam1->notify(new NewItemSubmittedNotification($lostPending));
        $satpam1->notify(new NewItemSubmittedNotification($foundPending));
        $satpam1->notify(new NewClaimSubmittedNotification($pendingClaim));
        $budi->notify(new ItemVerifiedNotification($foundAwaitingDeposit));
        $budi->notify(new ItemReceivedNotification($foundStoredWallet));
        $siti->notify(new ClaimReviewedNotification($approvedClaim));
        $andi->notify(new ClaimReviewedNotification($rejectedClaim));
        $andi->notify(new HandoverRecordedNotification($unconfirmedHandover));

        ActivityLog::create([
            'user_id' => $satpam1->id,
            'action' => 'item.received',
            'subject_type' => Item::class,
            'subject_id' => $foundStoredWallet->id,
            'description' => "Satpam {$satpam1->name} menerima fisik barang \"{$foundStoredWallet->name}\" (Kode: {$foundStoredWallet->inventory_code}) di {$posUtama->name}.",
        ]);

        ActivityLog::create([
            'user_id' => $satpam1->id,
            'action' => 'claim.approved',
            'subject_type' => Claim::class,
            'subject_id' => $approvedClaim->id,
            'description' => "Satpam {$satpam1->name} menyetujui klaim #{$approvedClaim->id} atas barang \"{$foundAwaitingPickup->name}\".",
        ]);

        ActivityLog::create([
            'user_id' => $satpam2->id,
            'action' => 'handover.recorded',
            'subject_type' => Handover::class,
            'subject_id' => $unconfirmedHandover->id,
            'description' => "Satpam {$satpam2->name} menyerahkan barang \"{$foundHandedOver->name}\" kepada {$andi->name}.",
        ]);

        ActivityLog::create([
            'user_id' => $andi->id,
            'action' => 'handover.confirmed',
            'subject_type' => Item::class,
            'subject_id' => $foundReturned->id,
            'description' => "{$andi->name} mengonfirmasi penerimaan barang \"{$foundReturned->name}\". Proses selesai.",
        ]);
    }
}
