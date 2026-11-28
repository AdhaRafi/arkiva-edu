<?php

namespace Database\Seeders;

use App\Models\LearningLevel;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL', 'admin@example.com');
        $admin = User::firstOrNew(['email' => $adminEmail]);
        $admin->fill([
            'name' => env('ADMIN_NAME', 'Arkiva Admin'),
            'password' => env('ADMIN_PASSWORD', 'password'),
        ]);
        $admin->is_admin = true;
        $admin->save();

        $catalog = [
            [
                'level' => [
                    'slug' => 'sd',
                    'name' => 'SD',
                    'stage_label' => 'Elementary School',
                    'description' => 'Everyday classroom vocabulary, polite greetings, and short concrete sentences connected to school and home life.',
                    'sort_order' => 1,
                    'translations' => [
                        'id' => [
                            'stage_label' => 'Sekolah Dasar',
                            'description' => 'Latihan kosakata benda sekitar, sapaan harian, dan kalimat sederhana yang dekat dengan kegiatan di rumah dan sekolah.',
                        ],
                    ],
                ],
                'topic' => [
                    'slug' => 'sapaan-dan-benda-di-kelas',
                    'title' => 'Greetings and Classroom Objects',
                    'description' => 'Learn friendly morning-to-afternoon greetings and common items on your school desk.',
                    'sort_order' => 1,
                    'translations' => [
                        'id' => [
                            'title' => 'Sapaan dan Benda di Kelas',
                            'description' => 'Mengenal ungkapan sapaan waktu pagi hingga sore serta nama benda yang sering dipakai di ruang kelas.',
                        ],
                    ],
                ],
                'lesson' => [
                    'slug' => 'menyapa-guru-dan-benda-meja-belajar',
                    'title' => 'Greeting Teachers and Naming Study Desk Items',
                    'difficulty' => 'Beginner (A1)',
                    'summary' => 'Practice polite morning greetings and name everyday items you pack in your school bag.',
                    'content' => <<<'HTML'
<p>When you meet a teacher or classmate in the morning, choose a polite greeting that matches the time of day:</p>
<ul>
    <li><strong>Good morning, Ma'am.</strong> (Used to greet a female teacher in the morning.)</li>
    <li><strong>Good morning, Sir.</strong> (Used to greet a male teacher in the morning.)</li>
    <li><strong>How are you today?</strong> (A friendly follow-up question.)</li>
</ul>
<p>At your study desk, you will also use these everyday classroom nouns in simple sentences:</p>
<ul>
    <li><strong>book</strong>: something you read or study from (example: <em>I put my book in the bag.</em>)</li>
    <li><strong>pencil</strong>: a wooden tool used for writing or drawing (example: <em>This is my pencil.</em>)</li>
    <li><strong>eraser</strong>: a small rubber tool used to remove pencil marks</li>
    <li><strong>chair</strong>: a seat with a back for one person</li>
</ul>
HTML,
                    'translations' => [
                        'id' => [
                            'title' => 'Menyapa Guru dan Mengenal Benda di Meja Belajar',
                            'difficulty' => 'Dasar (A1)',
                            'summary' => 'Belajar mengucapkan sapaan pagi yang sopan dan menyebutkan benda belajar sehari-hari.',
                            'content' => <<<'HTML'
<p>Saat bertemu guru atau teman pada pagi hari, gunakan sapaan yang sesuai dengan waktunya:</p>
<ul>
    <li><strong>Good morning, Ma'am.</strong> (Selamat pagi, Bu.)</li>
    <li><strong>Good morning, Sir.</strong> (Selamat pagi, Pak.)</li>
    <li><strong>How are you today?</strong> (Apa kabar hari ini?)</li>
</ul>
<p>Di meja belajar, kita juga sering memakai kata benda berikut dalam kalimat sederhana:</p>
<ul>
    <li><strong>book</strong>: buku (contoh: <em>I put my book in the bag.</em>)</li>
    <li><strong>pencil</strong>: pensil (contoh: <em>This is my pencil.</em>)</li>
    <li><strong>eraser</strong>: penghapus</li>
    <li><strong>chair</strong>: kursi</li>
</ul>
HTML,
                        ],
                    ],
                    'questions' => [
                        [
                            'type' => Question::TYPE_MULTIPLE_CHOICE,
                            'prompt' => 'Rani meets her teacher outside the classroom at 7:00 a.m. Which greeting is the most appropriate?',
                            'explanation' => "Use 'Good morning' to greet someone in the morning. 'Good night' is used when saying goodbye before going to sleep.",
                            'translations' => [
                                'id' => [
                                    'prompt' => 'Rani bertemu Ibu Guru di depan kelas pukul 07.00 pagi. Kalimat sapaan mana yang paling tepat?',
                                    'explanation' => "Gunakan 'Good morning' untuk menyapa pada pagi hari. 'Good night' dipakai saat berpamitan sebelum tidur.",
                                ],
                            ],
                            'options' => [
                                ['option_text' => "Good morning, Ma'am.", 'is_correct' => true],
                                ['option_text' => "Good night, Ma'am.", 'is_correct' => false],
                                ['option_text' => "See you tomorrow, Ma'am.", 'is_correct' => false],
                            ],
                        ],
                        [
                            'type' => Question::TYPE_FILL_BLANK,
                            'prompt' => 'Complete the sentence with the English noun for something you read at school: I put my ___ in the bag.',
                            'correct_answer' => 'book|books',
                            'explanation' => "'Book' (or plural 'books') fits naturally as an item you carry inside a school bag.",
                            'translations' => [
                                'id' => [
                                    'prompt' => "Lengkapi kalimat berikut dengan bahasa Inggris dari kata 'buku': I put my ___ in the bag.",
                                    'explanation' => "Kata 'book' berarti buku. Bentuk jamak 'books' juga dapat digunakan jika bukunya lebih dari satu.",
                                ],
                            ],
                        ],
                        [
                            'type' => Question::TYPE_MATCHING,
                            'prompt' => 'Match each classroom object with its correct meaning.',
                            'explanation' => "'Pencil' is for writing, 'eraser' removes pencil marks, and 'chair' is what you sit on.",
                            'translations' => [
                                'id' => [
                                    'prompt' => 'Pasangkan nama benda di kelas berikut dengan artinya dalam bahasa Indonesia.',
                                    'explanation' => "'Pencil' berarti pensil, 'eraser' berarti penghapus, dan 'chair' berarti kursi.",
                                ],
                            ],
                            'options' => [
                                [
                                    'option_text' => 'pencil',
                                    'match_text' => 'a wooden tool for writing',
                                    'translations' => ['id' => ['match_text' => 'pensil']],
                                ],
                                [
                                    'option_text' => 'eraser',
                                    'match_text' => 'removes pencil marks',
                                    'translations' => ['id' => ['match_text' => 'penghapus']],
                                ],
                                [
                                    'option_text' => 'chair',
                                    'match_text' => 'a seat at your desk',
                                    'translations' => ['id' => ['match_text' => 'kursi']],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'level' => [
                    'slug' => 'smp',
                    'name' => 'SMP',
                    'stage_label' => 'Junior High School',
                    'description' => 'Practical everyday conversations with friends and teachers, asking for directions, and checking school club schedules.',
                    'sort_order' => 2,
                    'translations' => [
                        'id' => [
                            'stage_label' => 'Sekolah Menengah Pertama',
                            'description' => 'Percakapan praktis sehari-hari bersama teman dan guru, menanyakan informasi, serta menceritakan jadwal kegiatan.',
                        ],
                    ],
                ],
                'topic' => [
                    'slug' => 'percakapan-sehari-hari-di-sekolah',
                    'title' => 'Everyday Conversations at School',
                    'description' => 'Asking politely where rooms are located and checking when after-school clubs begin.',
                    'sort_order' => 1,
                    'translations' => [
                        'id' => [
                            'title' => 'Percakapan Sehari-hari di Sekolah',
                            'description' => 'Menanyakan lokasi ruangan dan jadwal kegiatan ekstrakurikuler dengan kalimat yang sopan.',
                        ],
                    ],
                ],
                'lesson' => [
                    'slug' => 'menanyakan-arah-dan-jadwal-ekstrakurikuler',
                    'title' => 'Asking for Directions and Club Schedules',
                    'difficulty' => 'Elementary (A2)',
                    'summary' => 'How to ask politely for room locations and confirm starting times for school activities.',
                    'content' => <<<'HTML'
<p>When asking for directions from school staff or an older student, start with <strong>Excuse me</strong> to sound polite:</p>
<ul>
    <li><strong>Excuse me, could you tell me where the library is?</strong></li>
    <li><strong>Go straight and turn left. It is across from the canteen.</strong></li>
</ul>
<p>To ask when an activity begins, use the pattern <strong>What time does ... start?</strong>:</p>
<ul>
    <li><strong>What time does the English club start?</strong></li>
    <li><strong>It starts at three o'clock in the afternoon.</strong></li>
</ul>
HTML,
                    'translations' => [
                        'id' => [
                            'title' => 'Menanyakan Arah dan Waktu Kegiatan Ekstrakurikuler',
                            'difficulty' => 'Menengah Awal (A2)',
                            'summary' => 'Cara bertanya lokasi ruangan secara sopan dan memastikan jam mulai kegiatan di sekolah.',
                            'content' => <<<'HTML'
<p>Ketika menanyakan tempat kepada orang yang belum akrab atau kakak kelas, awali dengan <strong>Excuse me</strong> agar terdengar sopan:</p>
<ul>
    <li><strong>Excuse me, could you tell me where the library is?</strong> (Permisi, bisakah memberi tahu di mana perpustakaan?)</li>
    <li><strong>Go straight and turn left. It is across from the canteen.</strong> (Jalan lurus lalu belok kiri. Letaknya di seberang kantin.)</li>
</ul>
<p>Untuk menanyakan jam dimulainya kegiatan, gunakan pola <strong>What time does ... start?</strong>:</p>
<ul>
    <li><strong>What time does the English club start?</strong> (Jam berapa klub bahasa Inggris mulai?)</li>
    <li><strong>It starts at three o'clock in the afternoon.</strong> (Mulai pukul tiga sore.)</li>
</ul>
HTML,
                        ],
                    ],
                    'questions' => [
                        [
                            'type' => Question::TYPE_MULTIPLE_CHOICE,
                            'prompt' => 'Dimas wants to politely ask a school staff member where the library is. Which sentence is best?',
                            'explanation' => "'Excuse me, could you tell me...' is a natural, polite way to ask for directions in everyday conversation.",
                            'translations' => [
                                'id' => [
                                    'prompt' => 'Dimas ingin bertanya lokasi perpustakaan secara sopan kepada petugas sekolah. Kalimat mana yang tepat?',
                                    'explanation' => "Ungkapan 'Excuse me, could you tell me...' adalah cara sopan membuka pertanyaan arah dalam percakapan sehari-hari.",
                                ],
                            ],
                            'options' => [
                                ['option_text' => 'Excuse me, could you tell me where the library is?', 'is_correct' => true],
                                ['option_text' => 'Tell me the library right now.', 'is_correct' => false],
                                ['option_text' => 'Where you going to library?', 'is_correct' => false],
                            ],
                        ],
                        [
                            'type' => Question::TYPE_FILL_BLANK,
                            'prompt' => 'Complete the schedule question: What ___ does the English club start?',
                            'correct_answer' => 'time',
                            'explanation' => "The phrase 'What time' asks for the specific clock hour when an event begins.",
                            'translations' => [
                                'id' => [
                                    'prompt' => 'Lengkapi pertanyaan jadwal berikut: What ___ does the English club start?',
                                    'explanation' => "Frasa 'What time' digunakan untuk menanyakan jam atau pukul berapa suatu kegiatan dimulai.",
                                ],
                            ],
                        ],
                        [
                            'type' => Question::TYPE_MATCHING,
                            'prompt' => 'Match each direction phrase with its meaning.',
                            'explanation' => "These three phrases help you guide someone clearly down hallways and streets.",
                            'translations' => [
                                'id' => [
                                    'prompt' => 'Pasangkan ungkapan penunjuk arah berikut dengan artinya.',
                                    'explanation' => 'Ketiga petunjuk arah ini sering dipakai untuk menjelaskan letak ruangan di lingkungan sekolah maupun tempat umum.',
                                ],
                            ],
                            'options' => [
                                [
                                    'option_text' => 'turn left',
                                    'match_text' => 'change direction to the left side',
                                    'translations' => ['id' => ['match_text' => 'belok kiri']],
                                ],
                                [
                                    'option_text' => 'go straight',
                                    'match_text' => 'continue forward without turning',
                                    'translations' => ['id' => ['match_text' => 'jalan lurus']],
                                ],
                                [
                                    'option_text' => 'across from',
                                    'match_text' => 'on the opposite side of',
                                    'translations' => ['id' => ['match_text' => 'di seberang']],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'level' => [
                    'slug' => 'sma',
                    'name' => 'SMA',
                    'stage_label' => 'Senior High School',
                    'description' => 'Expressing reasoned opinions, reading academic study texts, and writing formal emails for scholarships or internships.',
                    'sort_order' => 3,
                    'translations' => [
                        'id' => [
                            'stage_label' => 'Sekolah Menengah Atas',
                            'description' => 'Menyampaikan pendapat beralasan, membaca teks studi, dan menulis pesan resmi untuk keperluan akademik atau magang.',
                        ],
                    ],
                ],
                'topic' => [
                    'slug' => 'pendapat-dan-komunikasi-resmi',
                    'title' => 'Expressing Opinions and Formal Study Communication',
                    'description' => 'Build constructive arguments in class discussions and write clear formal email openings.',
                    'sort_order' => 1,
                    'translations' => [
                        'id' => [
                            'title' => 'Menyampaikan Pendapat dan Komunikasi Studi',
                            'description' => 'Menyusun argumen singkat dalam diskusi kelas serta membuka email formal untuk program studi atau magang.',
                        ],
                    ],
                ],
                'lesson' => [
                    'slug' => 'menyatakan-pendapat-dan-pembuka-email-resmi',
                    'title' => 'Polite Disagreement in Discussions and Internship Emails',
                    'difficulty' => 'Intermediate (B1)',
                    'summary' => 'Respond constructively to differing viewpoints and write a clear formal email opening.',
                    'content' => <<<'HTML'
<p>In academic discussions or student council meetings, acknowledge the other speaker's idea before sharing a different perspective:</p>
<ul>
    <li><strong>I see your point, however I think we need more evidence first.</strong></li>
    <li><strong>In my opinion, extending the deadline will improve the report quality.</strong></li>
</ul>
<p>When writing a formal email to ask about a scholarship or student internship, state your purpose clearly in the opening line:</p>
<ul>
    <li><strong>Dear Internship Coordinator,</strong></li>
    <li><strong>I am writing to inquire about the student internship program this semester.</strong></li>
</ul>
HTML,
                    'translations' => [
                        'id' => [
                            'title' => 'Menyatakan Pendapat Sopan dalam Diskusi dan Email Magang',
                            'difficulty' => 'Menengah (B1)',
                            'summary' => 'Mengungkapkan ketidaksetujuan secara konstruktif dan menulis kalimat pembuka email formal.',
                            'content' => <<<'HTML'
<p>Dalam diskusi akademik atau rapat organisasi siswa, kita dapat menghargai pendapat lawan bicara terlebih dahulu sebelum menyampaikan pandangan berbeda:</p>
<ul>
    <li><strong>I see your point, however I think we need more evidence first.</strong> (Saya memahami maksudmu, namun menurut saya kita perlu bukti pendukung lebih dulu.)</li>
    <li><strong>In my opinion, extending the deadline will improve the report quality.</strong> (Menurut pendapat saya, memperpanjang batas waktu akan meningkatkan kualitas laporan.)</li>
</ul>
<p>Saat menulis email resmi untuk menanyakan beasiswa atau magang (<em>internship</em>), nyatakan tujuan pesan secara lugas di kalimat pertama:</p>
<ul>
    <li><strong>Dear Internship Coordinator,</strong></li>
    <li><strong>I am writing to inquire about the student internship program this semester.</strong> (Saya menulis pesan ini untuk menanyakan informasi program magang siswa semester ini.)</li>
</ul>
HTML,
                        ],
                    ],
                    'questions' => [
                        [
                            'type' => Question::TYPE_MULTIPLE_CHOICE,
                            'prompt' => 'In a group discussion, you want to express a different opinion politely. Which response is the most constructive?',
                            'explanation' => "Starting with 'I see your point, however...' shows respect for the speaker before introducing another reason.",
                            'translations' => [
                                'id' => [
                                    'prompt' => 'Dalam diskusi kelompok, kamu ingin menyampaikan pandangan berbeda secara sopan. Kalimat mana yang paling sesuai?',
                                    'explanation' => "Mengawali dengan 'I see your point, however...' menunjukkan sikap menghargai lawan bicara sebelum memberi alasan lain.",
                                ],
                            ],
                            'options' => [
                                ['option_text' => 'I see your point, however I think we need more data first.', 'is_correct' => true],
                                ['option_text' => 'Your opinion makes no sense at all.', 'is_correct' => false],
                                ['option_text' => 'Stop talking, my idea is better.', 'is_correct' => false],
                            ],
                        ],
                        [
                            'type' => Question::TYPE_FILL_BLANK,
                            'prompt' => 'Complete this formal email opening line: I am ___ to inquire about the student internship program.',
                            'correct_answer' => 'writing',
                            'explanation' => "'I am writing to inquire about...' is a clear, standard opening for formal academic or internship emails.",
                            'translations' => [
                                'id' => [
                                    'prompt' => 'Lengkapi kalimat pembuka email resmi berikut: I am ___ to inquire about the student internship program.',
                                    'explanation' => "Pola 'I am writing to inquire about...' adalah pembuka email resmi yang jelas untuk menanyakan informasi studi atau kerja.",
                                ],
                            ],
                        ],
                        [
                            'type' => Question::TYPE_MATCHING,
                            'prompt' => 'Match each academic and workplace term with its definition.',
                            'explanation' => "These three terms appear frequently in essay guidelines, scholarships, and internship applications.",
                            'translations' => [
                                'id' => [
                                    'prompt' => 'Pasangkan kosakata konteks studi dan kerja berikut dengan artinya.',
                                    'explanation' => "'Deadline' adalah batas waktu, 'application letter' adalah surat lamaran, dan 'evidence' adalah bukti pendukung.",
                                ],
                            ],
                            'options' => [
                                [
                                    'option_text' => 'deadline',
                                    'match_text' => 'the final date to submit work',
                                    'translations' => ['id' => ['match_text' => 'batas waktu pengumpulan']],
                                ],
                                [
                                    'option_text' => 'application letter',
                                    'match_text' => 'a formal letter applying for a role',
                                    'translations' => ['id' => ['match_text' => 'surat lamaran']],
                                ],
                                [
                                    'option_text' => 'evidence',
                                    'match_text' => 'facts or data supporting a claim',
                                    'translations' => ['id' => ['match_text' => 'bukti pendukung']],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($catalog as $entry) {
            $level = LearningLevel::updateOrCreate(
                ['slug' => $entry['level']['slug']],
                array_merge($entry['level'], ['is_published' => true]),
            );

            $topic = Topic::updateOrCreate(
                [
                    'learning_level_id' => $level->id,
                    'slug' => $entry['topic']['slug'],
                ],
                array_merge($entry['topic'], ['is_published' => true]),
            );

            $lessonData = $entry['lesson'];
            $questionsData = $lessonData['questions'];
            unset($lessonData['questions']);

            $lesson = Lesson::updateOrCreate(
                [
                    'topic_id' => $topic->id,
                    'slug' => $lessonData['slug'],
                ],
                array_merge($lessonData, [
                    'sort_order' => 1,
                    'is_published' => true,
                ]),
            );

            foreach ($questionsData as $qIndex => $qData) {
                $optionsData = $qData['options'] ?? [];
                unset($qData['options']);

                $question = Question::updateOrCreate(
                    [
                        'lesson_id' => $lesson->id,
                        'sort_order' => $qIndex + 1,
                    ],
                    $qData,
                );

                $question->options()->delete();
                foreach ($optionsData as $oIndex => $oData) {
                    $question->options()->create([
                        'option_text' => $oData['option_text'],
                        'match_text' => $oData['match_text'] ?? null,
                        'is_correct' => $oData['is_correct'] ?? false,
                        'sort_order' => $oIndex + 1,
                        'translations' => $oData['translations'] ?? null,
                    ]);
                }
            }
        }
    }
}
