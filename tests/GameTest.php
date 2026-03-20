<?php
declare(strict_types=1);
namespace Pendu\Tests;
use Pendu\Game;
use PHPUnit\Framework\TestCase;

class GameTest extends TestCase {
    public function testGameCanBeCreated(): void {
        $this->assertInstanceOf(Game::class, new Game("bonjour"));
    }
    public function testThrowsExceptionWithUppercaseWord(): void {
        $this->expectException(\InvalidArgumentException::class);
        new Game("Bonjour");
    }
    public function testThrowsExceptionWithDigits(): void {
        $this->expectException(\InvalidArgumentException::class);
        new Game("b0njour");
    }
    public function testThrowsExceptionWithZeroAttempts(): void {
        $this->expectException(\InvalidArgumentException::class);
        new Game("bonjour", 0);
    }
    public function testInitialStatusIsInProgress(): void {
        $game = new Game("bonjour");
        $this->assertTrue($game->isInProgress());
        $this->assertSame(Game::STATUS_IN_PROGRESS, $game->getStatus());
    }
    public function testInitialRemainingAttempts(): void {
        $this->assertSame(7, (new Game("bonjour", 7))->getRemainingAttempts());
    }
    public function testInitialGuessedLettersEmpty(): void {
        $this->assertEmpty((new Game("bonjour"))->getGuessedLetters());
    }
    public function testWordDisplayOnlyUnderscoresInitially(): void {
        $this->assertSame("_ _ _ _", (new Game("chat"))->getWordDisplay());
    }
    public function testWordDisplayRevealsGuessedLetter(): void {
        $game = new Game("chat"); $game->guess("c");
        $this->assertSame("c _ _ _", $game->getWordDisplay());
    }
    public function testWordDisplayRevealsAllOccurrences(): void {
        $game = new Game("pomme"); $game->guess("m");
        $this->assertSame("_ _ m m _", $game->getWordDisplay());
    }
    public function testCorrectGuessDoesNotDecrementAttempts(): void {
        $game = new Game("chat", 7); $game->guess("c");
        $this->assertSame(7, $game->getRemainingAttempts());
    }
    public function testWrongGuessDecrementsAttempts(): void {
        $game = new Game("chat", 7); $game->guess("z");
        $this->assertSame(6, $game->getRemainingAttempts());
    }
    public function testAlreadyGuessedDoesNotDecrementAttempts(): void {
        $game = new Game("chat", 7); $game->guess("z"); $game->guess("z");
        $this->assertSame(6, $game->getRemainingAttempts());
    }
    public function testAlreadyGuessedReturnsMessage(): void {
        $game = new Game("chat"); $game->guess("z");
        $this->assertStringContainsString("deja", $game->guess("z"));
    }
    public function testUppercaseIsConvertedToLowercase(): void {
        $game = new Game("chat"); $game->guess("C");
        $this->assertContains("c", $game->getGuessedLetters());
        $this->assertSame("c _ _ _", $game->getWordDisplay());
    }
    public function testInvalidInputReturnsError(): void {
        $this->assertStringContainsString("lettre", strtolower((new Game("chat"))->guess("1")));
    }
    public function testGameIsWonWhenAllLettersGuessed(): void {
        $game = new Game("chat");
        $game->guess("c"); $game->guess("h"); $game->guess("a"); $game->guess("t");
        $this->assertTrue($game->isWon());
    }
    public function testWinReturnsSuccessMessage(): void {
        $game = new Game("chat");
        $game->guess("c"); $game->guess("h"); $game->guess("a");
        $this->assertStringContainsString("Bravo", $game->guess("t"));
    }
    public function testGameIsLostWhenAttemptsReachZero(): void {
        $game = new Game("chat", 3);
        $game->guess("x"); $game->guess("y"); $game->guess("z");
        $this->assertTrue($game->isLost());
        $this->assertSame(0, $game->getRemainingAttempts());
    }
    public function testLossReturnsLostMessage(): void {
        $game = new Game("chat", 1);
        $this->assertStringContainsString("Perdu", $game->guess("z"));
    }
    public function testNoGuessAfterWin(): void {
        $game = new Game("ab"); $game->guess("a"); $game->guess("b");
        $this->assertStringContainsString("terminee", $game->guess("c"));
    }
    public function testNoGuessAfterLoss(): void {
        $game = new Game("chat", 1); $game->guess("z");
        $this->assertStringContainsString("terminee", $game->guess("c"));
    }
    public function testGetWordReturnsHiddenWord(): void {
        $this->assertSame("bonjour", (new Game("bonjour"))->getWord());
    }
}
