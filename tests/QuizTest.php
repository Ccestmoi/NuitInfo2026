<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class QuizTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
        quiz_reset();
    }

    public function testQuestionsSontCoherentes(): void
    {
        $questions = quiz_questions();
        $this->assertNotEmpty($questions);
        foreach ($questions as $q) {
            $this->assertArrayHasKey('q_fr', $q);
            $this->assertArrayHasKey('q_en', $q);
            $this->assertCount(4, $q['r_fr']);
            $this->assertCount(4, $q['r_en']);
            $this->assertGreaterThanOrEqual(0, $q['bonne']);
            $this->assertLessThan(4, $q['bonne']);
        }
    }

    public function testEtatInitial(): void
    {
        $etat = quiz_etat();
        $this->assertSame(0, $etat['index']);
        $this->assertSame(0, $etat['score']);
        $this->assertNull($etat['dernier']);
    }

    public function testBonneReponseIncrementeLeScore(): void
    {
        $questions = quiz_questions();
        $resultat = quiz_repondre($questions[0]['bonne']);
        $this->assertTrue($resultat['bonne']);
        $this->assertFalse($resultat['termine']);
        $this->assertSame(1, $resultat['score']);
        $this->assertSame(0, $resultat['index']);
        $this->assertSame(1, quiz_etat()['index']);
    }

    public function testMauvaiseReponseNeChangePasLeScore(): void
    {
        $questions = quiz_questions();
        $mauvaise = ($questions[0]['bonne'] + 1) % 4;
        $resultat = quiz_repondre($mauvaise);
        $this->assertFalse($resultat['bonne']);
        $this->assertSame(0, $resultat['score']);
        $this->assertFalse($resultat['termine']);
        $this->assertFalse(quiz_etat()['dernier']);
    }

    public function testDerniereQuestionTermineLeQuiz(): void
    {
        $questions = quiz_questions();
        $dernierIndex = count($questions) - 1;
        $_SESSION['quiz']['index'] = $dernierIndex;
        $resultat = quiz_repondre($questions[$dernierIndex]['bonne']);
        $this->assertTrue($resultat['termine']);
        $this->assertSame(1, $resultat['score']);
        $this->assertTrue(quiz_etat()['dernier']);
    }

    public function testParcoursCompletSansFaute(): void
    {
        $questions = quiz_questions();
        foreach ($questions as $i => $q) {
            $resultat = quiz_repondre($q['bonne']);
            $this->assertTrue($resultat['bonne']);
            $this->assertSame($i + 1, $resultat['score']);
        }
        $this->assertTrue($resultat['termine']);
        $this->assertSame(count($questions), quiz_etat()['score']);
    }

    public function testResetReinitialise(): void
    {
        quiz_repondre(quiz_questions()[0]['bonne']);
        quiz_reset();
        $etat = quiz_etat();
        $this->assertSame(0, $etat['index']);
        $this->assertSame(0, $etat['score']);
        $this->assertNull($etat['dernier']);
    }
}
