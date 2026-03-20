<?php
declare(strict_types=1);
namespace Pendu;

class Dictionary {
    private array $words;

    public function __construct(array $words = []) {
        $this->words = empty($words) ? [
            "programmation","ordinateur","clavier","souris","ecran",
            "serveur","reseau","internet","logiciel","algorithme",
            "variable","fonction","tableau","boucle","classe",
            "objet","methode","heritage","interface","polymorphisme"
        ] : $words;
        $this->validateWords();
    }

    public function getRandomWord(): string {
        return $this->words[array_rand($this->words)];
    }

    public function getWords(): array { return $this->words; }
    public function count(): int { return count($this->words); }

    private function validateWords(): void {
        foreach ($this->words as $word) {
            if (!preg_match("/^[a-z]+$/", $word)) {
                throw new \InvalidArgumentException("Le mot '{$word}' est invalide.");
            }
        }
    }
}
