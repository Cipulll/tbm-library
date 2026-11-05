<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Genre;
use App\Models\Member;
use App\Models\Rack;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Services\BorrowingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BorrowingPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_book_limit_is_enforced_for_each_member(): void
    {
        $user = $this->createUser();
        $this->actingAs($user);
        $member = $this->createMember();
        $this->createActiveLoan($user, $member, $this->createBookCopy('BK-2026-000001-01'));
        $newCopy = $this->createBookCopy('BK-2026-000002-01');
        Setting::setVal('maks_buku_pinjam', '1');

        try {
            app(BorrowingService::class)->createBorrowing([
                'member_id' => $member->id,
                'tanggal_pinjam' => today()->toDateString(),
                'tanggal_jatuh_tempo' => today()->addDays(7)->toDateString(),
                'copy_ids' => [$newCopy->id],
            ]);
            $this->fail('The active book limit should reject the new borrowing.');
        } catch (\Exception $exception) {
            $this->assertStringContainsString('Batas pinjaman', $exception->getMessage());
        }
    }

    public function test_loan_duration_policy_is_enforced(): void
    {
        $user = $this->createUser();
        $this->actingAs($user);
        $member = $this->createMember();
        $copy = $this->createBookCopy('BK-2026-000003-01');
        Setting::setVal('lama_pinjam_hari', '7');

        try {
            app(BorrowingService::class)->createBorrowing([
                'member_id' => $member->id,
                'tanggal_pinjam' => today()->toDateString(),
                'tanggal_jatuh_tempo' => today()->addDays(8)->toDateString(),
                'copy_ids' => [$copy->id],
            ]);
            $this->fail('The maximum loan duration should reject the borrowing.');
        } catch (\Exception $exception) {
            $this->assertStringContainsString('Lama peminjaman maksimal 7 hari', $exception->getMessage());
        }
    }

    public function test_due_date_today_is_not_marked_as_overdue(): void
    {
        $user = $this->createUser();
        $this->actingAs($user);
        $member = $this->createMember();
        $copy = $this->createBookCopy('BK-2026-000004-01');

        $borrowing = app(BorrowingService::class)->createBorrowing([
            'member_id' => $member->id,
            'tanggal_pinjam' => today()->subDay()->toDateString(),
            'tanggal_jatuh_tempo' => today()->toDateString(),
            'copy_ids' => [$copy->id],
        ]);

        $this->assertSame('Dipinjam', $borrowing->status);
    }

    public function test_dashboard_lists_and_marks_overdue_open_loans(): void
    {
        $user = $this->createUser();
        $this->actingAs($user);
        $member = $this->createMember();
        $copy = $this->createBookCopy('BK-2026-000005-01');
        $borrowing = $this->createActiveLoan($user, $member, $copy);
        $borrowing->update([
            'tanggal_jatuh_tempo' => today()->subDay()->toDateString(),
        ]);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Pengingat pengembalian')
            ->assertSee('Terlambat')
            ->assertSee('Buku Test');

        $this->assertSame('Terlambat', $borrowing->fresh()->status);
    }

    private function createUser(): User
    {
        $role = Role::create(['nama' => 'Petugas', 'slug' => 'petugas']);

        return User::create([
            'nama' => 'Petugas Test',
            'username' => 'petugas-test',
            'password' => 'password',
            'role_id' => $role->id,
        ]);
    }

    private function createMember(): Member
    {
        return Member::create([
            'nomor_anggota' => 'MBR-2026-000001',
            'nama' => 'Anggota Test',
            'jenis_kelamin' => 'Laki-laki',
            'kelas' => 'Umum',
            'nomor_hp' => '0800000000',
            'alamat' => 'Alamat test',
        ]);
    }

    private function createBookCopy(string $copyCode): BookCopy
    {
        $genre = Genre::create(['nama_genre' => 'Genre '.uniqid(), 'warna_label' => '#2563eb']);
        $rack = Rack::create(['kode_rak' => 'RAK-'.uniqid(), 'nama_rak' => 'Rak', 'lokasi' => 'Ruang Baca']);
        $book = Book::create([
            'kode_buku' => substr($copyCode, 0, -3),
            'isbn' => 'ISBN-'.uniqid(),
            'judul' => 'Buku Test',
            'penulis' => 'Penulis',
            'penerbit' => 'Penerbit',
            'tahun_terbit' => 2024,
            'genre_id' => $genre->id,
            'rack_id' => $rack->id,
            'bahasa' => 'Indonesia',
            'jumlah_halaman' => 100,
        ]);

        return BookCopy::create([
            'book_id' => $book->id,
            'nomor_eksemplar' => '01',
            'kode_buku_copy' => $copyCode,
            'nomor_inventaris' => 'INV-'.uniqid(),
            'status' => 'Tersedia',
        ]);
    }

    private function createActiveLoan(User $user, Member $member, BookCopy $copy): Borrowing
    {
        $borrowing = Borrowing::create([
            'member_id' => $member->id,
            'user_id' => $user->id,
            'tanggal_pinjam' => today()->subDays(2)->toDateString(),
            'tanggal_jatuh_tempo' => today()->addDays(5)->toDateString(),
            'status' => 'Dipinjam',
        ]);
        BorrowingDetail::create([
            'borrowing_id' => $borrowing->id,
            'book_copy_id' => $copy->id,
            'status' => 'Dipinjam',
        ]);
        $copy->update(['status' => 'Dipinjam']);

        return $borrowing;
    }
}
