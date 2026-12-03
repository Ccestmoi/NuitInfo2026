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
            foreach (['q_fr', 'q_en', 'fait_fr', 'fait_en'] as $cle) {
                $this->assertArrayHasKey($cle, $q);
                $this->assertNotSame('', trim($q[$cle]));
            }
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
        $this->assertSame([], $etat['reponses']);
        $this->assertFalse($etat['en_attente']);
        $this->assertNull($etat['dernier']);
        $this->assertFalse($etat['termine']);
    }

    public function testRepondreEnregistreLeFeedbackSansAvancer(): void
    {
        $q = quiz_questions()[0];
        $resultat = quiz_repondre($q['bonne']);
        $this->assertSame(['q' => 0, 'choix' => $q['bonne'], 'bonne' => true], $resultat);
        $etat = quiz_etat();
        $this->assertSame(0, $etat['index'], 'La question avance seulement via quiz=suite');
        $this->assertTrue($etat['en_attente']);
        $this->assertSame(1, $etat['score']);
        $this->assertSame(['choix' => $q['bonne'], 'bonne' => true], $etat['reponses'][0]);
    }

    public function testDoublePostNeDoubleComptePas(): void
    {
        $q = quiz_questions()[0];
        quiz_repondre($q['bonne']);
        quiz_repondre($q['bonne']); // double clic / F5 sur le POST
        $etat = quiz_etat();
        $this->assertSame(1, $etat['score'], 'Aucun point compté deux fois');
        $this->assertCount(1, $etat['reponses']);
    }

    public function testSuitePasseALaQuestionSuivante(): void
    {
        $q = quiz_questions()[0];
        quiz_repondre($q['bonne']);
        quiz_suite();
        $etat = quiz_etat();
        $this->assertSame(1, $etat['index']);
        $this->assertFalse($etat['en_attente']);
        $this->assertNull($etat['dernier']);
        $this->assertSame(1, $etat['score']);
    }

    public function testQuizTermineVraimentApresLaDerniereQuestion(): void
    {
        $questions = quiz_questions();
        $total = count($questions);
        foreach ($questions as $i => $q) {
            quiz_repondre($q['bonne']);
            quiz_suite();
            $etat = quiz_etat();
            if ($i < $total - 1) {
                $this->assertFalse($etat['termine'], "Le quiz ne doit pas finir à la question $i");
            }
        }
        $this->assertTrue($etat['termine'], 'Le quiz se termine après la dernière question');
        $this->assertSame($total, $etat['score']);

        // toute réponse après la fin est ignorée
        quiz_repondre(0);
        $this->assertSame($total, quiz_etat()['score']);
    }

    public function testMauvaiseReponseNeScorePas(): void
    {
        $q = quiz_questions()[0];
        $mauvaise = ($q['bonne'] + 1) % 4;
        $resultat = quiz_repondre($mauvaise);
        $this->assertFalse($resultat['bonne']);
        $etat = quiz_etat();
        $this->assertSame(0, $etat['score']);
        $this->assertFalse($etat['reponses'][0]['bonne']);
        $this->assertSame($mauvaise, $etat['reponses'][0]['choix']);
    }

    public function testRangsMusee(): void
    {
        $this->assertSame(1, quiz_rang(4, 4));
        $this->assertSame(2, quiz_rang(3, 4));
        $this->assertSame(3, quiz_rang(2, 4));
        $this->assertSame(4, quiz_rang(1, 4));
        $this->assertSame(4, quiz_rang(0, 4));
        $this->assertSame(4, quiz_rang(0, 0));
    }

    public function testResetReinitialiseTout(): void
    {
        quiz_repondre(quiz_questions()[0]['bonne']);
        quiz_suite();
        quiz_reset();
        $etat = quiz_etat();
        $this->assertSame(0, $etat['index']);
        $this->assertSame(0, $etat['score']);
        $this->assertSame([], $etat['reponses']);
        $this->assertFalse($etat['termine']);
        $this->assertFalse($etat['en_attente']);
    }
}
