<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

#[Fillable(['name', 'slug', 'stage_label', 'description', 'sort_order', 'is_published', 'translations'])]
class LearningLevel extends Model
{
    use HasTranslations;

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_published' => 'boolean',
            'translations' => 'array',
        ];
    }

    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class)->orderBy('sort_order');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Combine authenticated database attempts and current guest session completions.
     *
     * @return list<int>
     */
    public static function resolvedCompletedLessonIds(?User $user = null): array
    {
        $guestIds = array_map('intval', (array) session('guest_completed_lessons', []));
        $activeUser = $user ?? Auth::user();

        $dbIds = $activeUser
            ? $activeUser->quizAttempts()->pluck('lesson_id')->map(fn ($id): int => (int) $id)->all()
            : [];

        return array_values(array_unique(array_filter(array_merge($guestIds, $dbIds))));
    }

    /**
     * Evaluate stage completion progress from required lesson IDs vs completed lesson IDs.
     *
     * @param  list<int>  $requiredLessonIds
     * @param  list<int>  $completedLessonIds
     * @return array{total: int, completed: int, remaining: int, percentage: int, unlocked: bool}
     */
    public static function calculateAwardMetrics(array $requiredLessonIds, array $completedLessonIds): array
    {
        $required = array_values(array_unique(array_map('intval', $requiredLessonIds)));
        $doneSet = array_unique(array_map('intval', $completedLessonIds));

        $total = count($required);
        $completed = count(array_intersect($required, $doneSet));

        return [
            'total' => $total,
            'completed' => $completed,
            'remaining' => max(0, $total - $completed),
            'percentage' => $total > 0 ? (int) round(($completed / $total) * 100) : 0,
            'unlocked' => $total > 0 && $completed >= $total,
        ];
    }

    /**
     * Compute stage award completion status for all published interactive lessons in this stage.
     *
     * @param  list<int>  $completedLessonIds
     * @return array{total: int, completed: int, remaining: int, percentage: int, unlocked: bool}
     */
    public function awardProgress(array $completedLessonIds): array
    {
        $requiredLessonIds = Lesson::query()
            ->where('is_published', true)
            ->whereHas('questions')
            ->whereHas('topic', fn (Builder $q) => $q->where('is_published', true)->where('learning_level_id', $this->id))
            ->pluck('id')
            ->map(fn ($id): int => (int) $id)
            ->all();

        return self::calculateAwardMetrics($requiredLessonIds, $completedLessonIds);
    }

    /**
     * Stage-specific visual tokens, photography, and localized hero copy.
     *
     * @return array<string, string>
     */
    public function visualTheme(): array
    {
        $isId = app()->getLocale() === 'id';

        return match ($this->slug) {
            'sd' => [
                'headline' => $isId
                    ? 'Tempat Belajar, Bermain & Mengenal Kata Baru'
                    : 'Where Young Learners Play, Speak & Discover Words',
                'subheadline' => $isId
                    ? 'Latihan bahasa Inggris yang ringan dan menyenangkan untuk siswa Sekolah Dasar lewat benda kelas serta sapaan harian.'
                    : 'Light, joyful English practice for Elementary School students through classroom objects and friendly daily greetings.',
                'tagline' => $isId ? 'Dunia Kata & Sapaan Ceria' : 'Cheerful Words & Daily Greetings',
                'sample_en' => "Good morning, Ma'am! I put my book in the bag.",
                'sample_id' => $isId
                    ? 'Selamat pagi, Bu! Saya memasukkan buku ke dalam tas.'
                    : 'Polite morning greeting and naming everyday classroom items.',
                'hero_photo' => '/images/photos/sd_photo.jpg',
                'hero_alt' => $isId
                    ? 'Anak-anak Sekolah Dasar belajar bersama di meja kelas yang cerah'
                    : 'Elementary school children learning and drawing together at a bright classroom desk',
                'card_image' => '/images/cards/sd_cutout.png',
                'card_alt' => $isId
                    ? 'Ilustrasi anak SD laki-laki dan perempuan berseragam merah putih ceria memegang buku pelajaran'
                    : 'Cheerful Indonesian elementary school boy and girl in red and white uniforms holding a green book',
                'card_focus' => $isId
                    ? 'SAPAAN & KATA HARIAN CERIA'
                    : 'CHEERFUL DAILY GREETINGS',
                'card_desc' => $isId
                    ? 'Jalur awal yang menyenangkan bagi siswa SD untuk mengenal benda di meja kelas, menyapa guru serta teman dengan sopan, dan membangun kosakata harian secara bertahap.'
                    : 'Fun starter path for young learners to recognize classroom objects, greet teachers and friends politely, and build everyday English vocabulary step by step.',
                'stage_art' => '/images/stages/sd.jpg',
                'cutout_left' => '/images/stages/sd.jpg',
                'cutout_right' => '/images/photos/star_kid_1.jpg',
                'pastel_card' => 'bg-[#EEF9EB] dark:bg-[#162619]',
                'pastel_badge' => 'bg-[#D6F1CE] text-[#14532D] dark:bg-[#1F3A24] dark:text-[#BBF7D0]',
                'pill' => 'bg-[#FDECE2] text-[#9A3412] dark:bg-[#362015] dark:text-[#FDBA74]',
            ],
            'smp' => [
                'headline' => $isId
                    ? 'Berani Ngobrol Bahasa Inggris di Sekolah Setiap Hari'
                    : 'Speak Everyday English with Confidence at School',
                'subheadline' => $isId
                    ? 'Pelajari ungkapan sopan saat menanyakan arah ruangan, mengobrol bersama teman, dan mengatur jadwal ekskul SMP.'
                    : 'Practice polite ways to ask for room directions, chat with friends, and check junior high club schedules.',
                'tagline' => $isId ? 'Percakapan Aktif di Sekolah' : 'Active School Conversations',
                'sample_en' => 'Excuse me, what time does the English club start?',
                'sample_id' => $isId
                    ? 'Permisi, jam berapa kegiatan klub bahasa Inggris dimulai?'
                    : 'Asking politely about club times and school locations.',
                'hero_photo' => '/images/photos/smp_photo.jpg',
                'hero_alt' => $isId
                    ? 'Siswa Sekolah Menengah Pertama belajar bersama guru di ruang kelas yang terang'
                    : 'Junior high school students learning together in a bright modern classroom',
                'card_image' => '/images/cards/smp_cutout.png',
                'card_alt' => $isId
                    ? 'Ilustrasi tiga siswa SMP berseragam putih biru melambaikan tangan sambil membawa buku'
                    : 'Three cheerful Indonesian junior high students in white and navy uniforms waving with books',
                'card_focus' => $isId
                    ? 'PERCAKAPAN AKTIF DI SEKOLAH'
                    : 'ACTIVE SCHOOL CONVERSATIONS',
                'card_desc' => $isId
                    ? 'Jalur percakapan praktis bagi siswa SMP untuk menanyakan letak ruangan, mengobrol luwes bersama teman sekelas, serta membahas jadwal kegiatan ekstrakurikuler.'
                    : 'Practical speaking path for junior high students to ask for room directions, chat naturally with classmates, and talk about school club schedules with confidence.',
                'stage_art' => '/images/stages/smp.jpg',
                'cutout_left' => '/images/stages/smp.jpg',
                'cutout_right' => '/images/photos/star_kid_2.jpg',
                'pastel_card' => 'bg-[#EAF3FA] dark:bg-[#142230]',
                'pastel_badge' => 'bg-[#D3E7F8] text-[#1E3A8A] dark:bg-[#1E344D] dark:text-[#BFDBFE]',
                'pill' => 'bg-[#EAF3FA] text-[#1E3A8A] dark:bg-[#1E344D] dark:text-[#BFDBFE]',
            ],
            'sma' => [
                'headline' => $isId
                    ? 'Siap Diskusi Kritis, Studi Lanjut & Dunia Magang'
                    : 'Master Critical Discussion, Study & Career Writing',
                'subheadline' => $isId
                    ? 'Asah cara menyampaikan pendapat beralasan dalam diskusi kelas serta menulis email resmi untuk persiapan studi dan karier SMA.'
                    : 'Sharpen reasoned opinions in group discussions and write clear formal emails for senior high study and internships.',
                'tagline' => $isId ? 'Diskusi Akademik & Komunikasi Resmi' : 'Academic Discussion & Formal Writing',
                'sample_en' => 'I see your point, however I think we need more evidence first.',
                'sample_id' => $isId
                    ? 'Saya memahami maksudmu, namun kita perlu bukti pendukung terlebih dahulu.'
                    : 'Expressing constructive disagreement backed by clear reasoning.',
                'hero_photo' => '/images/photos/sma_photo.jpg',
                'hero_alt' => $isId
                    ? 'Kelompok pelajar berdiskusi aktif menggunakan laptop di depan rak buku perpustakaan'
                    : 'Senior high students collaborating around a laptop in front of library bookshelves',
                'card_image' => '/images/cards/sma_cutout.png',
                'card_alt' => $isId
                    ? 'Ilustrasi tiga siswa SMA berseragam putih abu-abu ceria melambaikan tangan bersama'
                    : 'Three joyful Indonesian senior high students in white and grey uniforms waving together',
                'card_focus' => $isId
                    ? 'DISKUSI KRITIS & TULISAN RESMI'
                    : 'CRITICAL DISCUSSION & WRITING',
                'card_desc' => $isId
                    ? 'Jalur akademik terarah bagi siswa SMA untuk menyampaikan pendapat beralasan dalam diskusi kelompok serta menulis email resmi untuk persiapan studi dan magang.'
                    : 'Focused academic path for senior high students to express reasoned opinions in group discussions and write polite formal emails for study or internships.',
                'stage_art' => '/images/stages/sma.jpg',
                'cutout_left' => '/images/stages/sma.jpg',
                'cutout_right' => '/images/photos/star_kid_2.jpg',
                'pastel_card' => 'bg-[#ECE4FF] dark:bg-[#1E1933]',
                'pastel_badge' => 'bg-[#DDD0FF] text-[#3B1D9E] dark:bg-[#2E2552] dark:text-[#DDD6FE]',
                'pill' => 'bg-[#ECE4FF] text-[#3B1D9E] dark:bg-[#2E2552] dark:text-[#DDD6FE]',
            ],
            default => [
                'headline' => $isId
                    ? 'Tempat Belajar Bahasa Inggris secara Bertahap'
                    : 'Step-by-Step Interactive English Practice',
                'subheadline' => $isId
                    ? 'Penjelasan ringkas yang dipadukan dengan latihan soal interaktif.'
                    : 'Clear explanations paired with interactive practice exercises.',
                'tagline' => $isId ? 'Latihan Bahasa Inggris Bertahap' : 'Guided English Practice',
                'sample_en' => 'Let us practice English step by step.',
                'sample_id' => $isId
                    ? 'Mari berlatih bahasa Inggris secara bertahap.'
                    : 'Clear daily practice builds lasting fluency.',
                'hero_photo' => '/images/photos/sd_photo.jpg',
                'hero_alt' => 'Students learning English together in a classroom',
                'card_image' => '/images/cards/sd_cutout.png',
                'card_alt' => 'Cartoon student holding a book',
                'card_focus' => $isId ? 'LATIHAN BAHASA INGGRIS BERTAHAP' : 'GUIDED ENGLISH PRACTICE',
                'card_desc' => $isId
                    ? 'Penjelasan ringkas yang dipadukan dengan latihan soal interaktif.'
                    : 'Clear explanations paired with interactive practice exercises.',
                'stage_art' => '/images/stages/sd.jpg',
                'cutout_left' => '/images/stages/sd.jpg',
                'cutout_right' => '/images/photos/star_kid_1.jpg',
                'pastel_card' => 'bg-[#FAF0D7] dark:bg-[#292214]',
                'pastel_badge' => 'bg-[#F5E2B3] text-[#78350F] dark:bg-[#3D3118] dark:text-[#FDE68A]',
                'pill' => 'bg-[#FDECE2] text-[#9A3412] dark:bg-[#362015] dark:text-[#FDBA74]',
            ],
        };
    }
}
