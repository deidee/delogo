<?php
declare(strict_types = 1);

require_once dirname(__DIR__) . '/src/DeLogo.php';

class TestLogo extends \deidee\DeLogo
{
    public function useDate(string $date): void
    {
        $this->date = new DateTime($date);
        $this->populatePalette();
    }

    public function colors(): array
    {
        $property = new ReflectionProperty(\deidee\DeLogo::class, 'palette');
        $property->setAccessible(true);

        return $property->getValue($this);
    }
}

function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function checkColors(array $colors, array $bounds): void
{
    check(count($colors) > 0, 'Palette must not be empty.');
    foreach ($colors as $color) {
        check((bool) preg_match('/^rgba\((\d+), (\d+), (\d+), \.5\)$/', $color, $matches), 'Unexpected RGBA: ' . $color);
        foreach ($bounds as $i => [$min, $max]) {
            $channel = (int) $matches[$i + 1];
            check($channel >= $min && $channel <= $max, 'Channel outside brand range: ' . $color);
        }
    }
}

$jade = [[0, 127], [127, 255], [0, 191]];
$halo = [[224, 255], [160, 255], [0, 31]];
$pink = 'rgba(255, 68, 136, .5)';

$default = new TestLogo('deNous');
$default->useDate('2026-06-01');
check($default->getBrand() === 'deidee', 'Default brand must be deidee.');
checkColors($default->colors(), $jade);

$gold = new TestLogo('deNous', ['brand' => 'denous']);
$gold->useDate('2026-06-01');
check($gold->getBrand() === 'denous', 'Constructor must select denous.');
checkColors($gold->colors(), $halo);
check(count($gold->colors()) === count($default->colors()), 'Brand must not change block count.');

$default->setBrand('denous');
checkColors($default->colors(), $halo);
$default->setText('deHalo');
checkColors($default->colors(), $halo);
$default->setBrand('deidee');
checkColors($default->colors(), $jade);

for ($i = 0; $i < 1000; $i++) {
    checkColors([$gold->deHalo()], $halo);
    checkColors([$gold->deJade()], $jade);
}

foreach (['deidee' => $jade, 'denous' => $halo] as $brand => $bounds) {
    $logo = new TestLogo('deNous', ['brand' => $brand]);
    $logo->useDate('2026-10-01');
    $colors = $logo->colors();
    check(count(array_filter($colors, function ($color) use ($pink) {
        return $color === $pink;
    })) === 1, 'October must retain its pink override.');
    checkColors(array_values(array_diff($colors, [$pink])), $bounds);
}

try {
    $gold->setBrand('unknown');
    throw new RuntimeException('An unknown brand must be rejected.');
} catch (InvalidArgumentException $exception) {
    check($gold->getBrand() === 'denous', 'Invalid branding must not affect the palette.');
}

echo "Brand palette tests passed.\n";
