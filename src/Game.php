<?php
declare(strict_types=1);
namespace Pendu;

class Game {
    public const STATUS_IN_PROGRESS = "in_progress";
    public const STATUS_WON  = "won";
    public const STATUS_LOST = "lost";

    private string $wordToGuess;
    private int $maxAttempts;
    private int $remainingAttempts;
    private array $guessedLetters = [];
    private array $wrongLetters   = [];
    private string $status;

    public function __construct(string $word, int $maxAttempts = 7) {
        if (!preg_match("/^[a-z]+$/", $word))
            throw new \InvalidArgumentException("Le mot est invalide.");
        if ($maxAttempts <= 0)
            throw new \InvalidArgumentException("Le nombre de tentatives doit etre superieur a 0.");
        $this->wordToGuess       = $word;
        $this->maxAttempts       = $maxAttempts;
        $this->remainingAttempts = $maxAttempts;
        $this->status            = self::STATUS_IN_PROGRESS;
    }

    public function guess(string $letter): string {
        if ($this->status !== self::STATUS_IN_PROGRESS) return "La partie est terminee.";
        $letter = strtolower(trim($letter));
        if (!preg_match("/^[a-z]$/", $letter)) return "Veuillez proposer une seule lettre de l alphabet.";
        if (in_array($letter, $this->guessedLetters, true)) return "La lettre '{$letter}' a deja ete proposee.";
        $this->guessedLetters[] = $letter;
        if (str_contains($this->wordToGuess, $letter)) {
            $this->updateStatus();
            if ($this->status === self::STATUS_WON) return "Bravo ! Vous avez trouve le mot : '{$this->wordToGuess}' !";
            return "Bonne reponse ! La lettre '{$letter}' est dans le mot.";
        }
        $this->wrongLetters[] = $letter;
        $this->remainingAttempts--;
        $this->updateStatus();
        if ($this->status === self::STATUS_LOST) return "Perdu ! Le mot etait : '{$this->wordToGuess}'.";
        return "La lettre '{$letter}' n est pas dans le mot. Il vous reste {$this->remainingAttempts} tentative(s).";
    }

    public function getWordDisplay(): string {
        return implode(" ", array_map(fn($c) => in_array($c, $this->guessedLetters, true) ? $c : "_", str_split($this->wordToGuess)));
    }

    public function getRemainingAttempts(): int { return $this->remainingAttempts; }
    public function getMaxAttempts(): int        { return $this->maxAttempts; }
    public function getGuessedLetters(): array   { return $this->guessedLetters; }
    public function getWrongLetters(): array     { return $this->wrongLetters; }
    public function getStatus(): string          { return $this->status; }
    public function isWon(): bool                { return $this->status === self::STATUS_WON; }
    public function isLost(): bool               { return $this->status === self::STATUS_LOST; }
    public function isInProgress(): bool         { return $this->status === self::STATUS_IN_PROGRESS; }
    public function getWord(): string            { return $this->wordToGuess; }

    private function isAlreadyGuessed(string $letter): bool { return in_array($letter, $this->guessedLetters, true); }
    private function updateStatus(): void {
        if ($this->allLettersFound()) $this->status = self::STATUS_WON;
        elseif ($this->remainingAttempts <= 0) $this->status = self::STATUS_LOST;
    }
    private function allLettersFound(): bool {
        foreach (str_split($this->wordToGuess) as $c)
            if (!in_array($c, $this->guessedLetters, true)) return false;
        return true;
    }
}
