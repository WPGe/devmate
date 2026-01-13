<?php

namespace App\DataFixtures;

use App\Entity\Direction;
use App\Entity\Question;
use App\Entity\Skill;
use App\Entity\User;
use App\Entity\UserAnswer;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class QuestionFixture extends Fixture implements DependentFixtureInterface
{
    public const DIRECTION_REFERENCE = 'direction-php';
    public const SKILL_REFERENCE = 'skill-arrays';
    public const QUESTION_1_REFERENCE = 'question-1';
    public const QUESTION_2_REFERENCE = 'question-2';

    public function getDependencies(): array
    {
        return [UserFixture::class];
    }

    public function load(ObjectManager $manager): void
    {
        $direction = new Direction();
        $direction->setName("PHP Development");
        $direction->setDescription("Learn PHP Development");
        $manager->persist($direction);
        $this->addReference(self::DIRECTION_REFERENCE, $direction);

        $skill = new Skill();
        $skill->setName("Arrays");
        $skill->setDescription("Learn PHP Arrays");
        $skill->setDirection($direction);
        $skill->setPosition(1);
        $manager->persist($skill);
        $this->addReference(self::SKILL_REFERENCE, $skill);

        $question1 = new Question();
        $question1->setSkill($skill);
        $question1->setType(Question::TYPE_MULTIPLE_CHOICE);
        $question1->setQuestion("What is an array?");
        $question1->setOptions(['A' => 'List of elements', 'B' => 'Single value', 'C' => 'Function']);
        $question1->setCorrectAnswer('A');
        $question1->setXpReward(10);
        $question1->setPosition(1);
        $manager->persist($question1);
        $this->addReference(self::QUESTION_1_REFERENCE, $question1);

        $question2 = new Question();
        $question2->setSkill($skill);
        $question2->setType(Question::TYPE_TEXT);
        $question2->setQuestion("How to create an array?");
        $question2->setCorrectAnswer('$arr = array();');
        $question2->setXpReward(20);
        $question2->setPosition(2);
        $manager->persist($question2);
        $this->addReference(self::QUESTION_2_REFERENCE, $question2);

        $user = $this->getReference(UserFixture::USER_REFERENCE, User::class);

        $userAnswer = new UserAnswer();
        $userAnswer->setUser($user);
        $userAnswer->setQuestion($question1);
        $userAnswer->setUserAnswer('A');
        $userAnswer->setCorrect(true);
        $userAnswer->setAiScore(100);
        $userAnswer->setAiFeedback('Great answer!');
        $userAnswer->setAiExplanation('Arrays are ordered lists of elements');
        $manager->persist($userAnswer);

        $manager->flush();
    }
}
