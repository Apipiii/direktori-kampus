<?php

namespace App\Services;

use App\Models\Ruang;

class BinarySearchTree
{
    private ?array $root = null;

    public function insert(Ruang $ruang): void
    {
        $node = [
            'key' => (int) $ruang->kode_ruang,
            'value' => $ruang,
            'left' => null,
            'right' => null,
        ];

        if ($this->root === null) {
            $this->root = $node;
            return;
        }

        $current = &$this->root;

        while (true) {
            if ($node['key'] < $current['key']) {
                if ($current['left'] === null) {
                    $current['left'] = $node;
                    return;
                }
                $current = &$current['left'];
            } elseif ($node['key'] > $current['key']) {
                if ($current['right'] === null) {
                    $current['right'] = $node;
                    return;
                }
                $current = &$current['right'];
            } else {
                // Kode ruang harus unik; data dengan kode sama tidak dimasukkan dua kali.
                return;
            }
        }
    }

    public function search(int $kode): ?Ruang
    {
        $current = $this->root;

        while ($current !== null) {
            if ($kode === $current['key']) {
                return $current['value'];
            }

            $current = $kode < $current['key']
                ? $current['left']
                : $current['right'];
        }

        return null;
    }

    public function inOrder(): array
    {
        $result = [];
        $this->walkInOrder($this->root, $result);
        return $result;
    }

    private function walkInOrder(?array $node, array &$result): void
    {
        if ($node === null) {
            return;
        }

        $this->walkInOrder($node['left'], $result);
        $result[] = $node['value'];
        $this->walkInOrder($node['right'], $result);
    }
}
