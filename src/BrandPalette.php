<?php
declare(strict_types = 1);

namespace deidee;

trait BrandPalette
{
    private $brand = 'deidee';

    protected function selectBrand(string $brand): void
    {
        if (!in_array($brand, ['deidee', 'denous'], true)) {
            throw new \InvalidArgumentException('Unknown logo brand: ' . $brand);
        }

        $this->brand = $brand;
    }

    public function setBrand(string $brand): void
    {
        $this->selectBrand($brand);
    }

    public function getBrand(): string
    {
        return $this->brand;
    }

    protected function deJadeChannels(): array
    {
        return [mt_rand(0, 127), mt_rand(127, 255), mt_rand(0, 191)];
    }

    protected function deHaloChannels(): array
    {
        return [mt_rand(224, 255), mt_rand(160, 255), mt_rand(0, 31)];
    }

    public function deJade()
    {
        [$r, $g, $b] = $this->deJadeChannels();

        return "rgba($r, $g, $b, .5)";
    }

    public function deHalo()
    {
        [$r, $g, $b] = $this->deHaloChannels();

        return "rgba($r, $g, $b, .5)";
    }

    protected function brandColor()
    {
        return $this->brand === 'denous' ? $this->deHalo() : $this->deJade();
    }

    protected function brandChannels(): array
    {
        return $this->brand === 'denous' ? $this->deHaloChannels() : $this->deJadeChannels();
    }
}
