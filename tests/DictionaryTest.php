<?php
declare(strict_types=1);
namespace Pendu\Tests;
use Pendu\Dictionary;
use PHPUnit\Framework\TestCase;

class DictionaryTest extends TestCase {
    public function testCanBeCreatedWithDefaultWords(): void {
        $this->assertGreaterThan(0, (new Dictionary())->count());
    }
    public function testCanBeCreatedWithCustomWords(): void {
        $words = ["chat","chien","souris"];
        $this->assertSame($words, (new Dictionary($words))->getWords());
    }
    public function testCountReturnsCorrectNumber(): void {
        $this->assertSame(3, (new Dictionary(["chat","chien","lapin"]))->count());
    }
    public function testThrowsExceptionWhenWordContainsUppercase(): void {
        $this->expectException(\InvalidArgumentException::class);
        new Dictionary(["Chat"]);
    }
    public function testThrowsExceptionWhenWordContainsDigits(): void {
        $this->expectException(\InvalidArgumentException::class);
        new Dictionary(["ch4t"]);
    }
    public function testThrowsExceptionWhenWordContainsSpace(): void {
        $this->expectException(\InvalidArgumentException::class);
        new Dictionary(["chat chien"]);
    }
    public function testGetRandomWordReturnsWordFromDictionary(): void {
        $words = ["chat","chien","lapin"];
        $this->assertContains((new Dictionary($words))->getRandomWord(), $words);
    }
    public function testGetRandomWordWithSingleWord(): void {
        $this->assertSame("unique", (new Dictionary(["unique"]))->getRandomWord());
    }
    public function testDefaultDictionaryOnlyLowercaseLetters(): void {
        foreach ((new Dictionary())->getWords() as $word)
            $this->assertMatchesRegularExpression("/^[a-z]+$/", $word);
    }
}
