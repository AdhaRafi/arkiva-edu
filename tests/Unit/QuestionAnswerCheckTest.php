<?php

namespace Tests\Unit;

use App\Models\AnswerOption;
use App\Models\Question;
use App\Models\User;
use PHPUnit\Framework\TestCase;

class QuestionAnswerCheckTest extends TestCase
{
    public function test_multiple_choice_validates_against_question_options(): void
    {
        $question = new Question(['type' => Question::TYPE_MULTIPLE_CHOICE]);

        $right = new AnswerOption(['option_text' => 'Good morning', 'is_correct' => true]);
        $right->id = 10;

        $wrong = new AnswerOption(['option_text' => 'Good night', 'is_correct' => false]);
        $wrong->id = 11;

        $question->setRelation('options', new \Illuminate\Database\Eloquent\Collection([$right, $wrong]));

        $this->assertTrue($question->checkAnswer('10'));
        $this->assertFalse($question->checkAnswer('11'));
        $this->assertFalse($question->checkAnswer('999'));
    }

    public function test_fill_blank_normalizes_case_spaces_and_variants(): void
    {
        $question = new Question([
            'type' => Question::TYPE_FILL_BLANK,
            'correct_answer' => 'book|books',
        ]);

        $this->assertTrue($question->checkAnswer('  Book. '));
        $this->assertTrue($question->checkAnswer('BOOKS'));
        $this->assertFalse($question->checkAnswer('pencil'));
        $this->assertFalse($question->checkAnswer('   '));
    }

    public function test_matching_requires_every_pair_to_match(): void
    {
        $question = new Question(['type' => Question::TYPE_MATCHING]);

        $optA = new AnswerOption(['option_text' => 'pencil', 'match_text' => 'pensil']);
        $optA->id = 1;

        $optB = new AnswerOption(['option_text' => 'chair', 'match_text' => 'kursi']);
        $optB->id = 2;

        $question->setRelation('options', new \Illuminate\Database\Eloquent\Collection([$optA, $optB]));

        $this->assertTrue($question->checkAnswer([1 => 'pensil', 2 => 'kursi']));
        $this->assertFalse($question->checkAnswer([1 => 'kursi', 2 => 'pensil']));
        $this->assertFalse($question->checkAnswer([1 => 'pensil']));
    }

    public function test_user_fill_ignores_browser_submitted_is_admin_attribute(): void
    {
        $user = new User;
        $user->fill([
            'name' => 'Siswa',
            'email' => 'siswa@example.com',
            'password' => 'secret1234',
            'is_admin' => true,
        ]);

        $this->assertFalse((bool) ($user->getAttributes()['is_admin'] ?? false));
    }
}
