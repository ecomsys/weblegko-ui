<?php

namespace Weblegko\UI\Support;

/**
 * Встроенный список стран для телефонного и адресного полей.
 */
class Countries
{
    /**
     * @return array<int, array{code: string, dial: string, name: string, flag: string}>
     */
    public static function all(): array
    {
        $rows = [
            ['US', '+1', 'United States'],
            ['CA', '+1', 'Canada'],
            ['GB', '+44', 'United Kingdom'],
            ['DE', '+49', 'Germany'],
            ['FR', '+33', 'France'],
            ['ES', '+34', 'Spain'],
            ['IT', '+39', 'Italy'],
            ['NL', '+31', 'Netherlands'],
            ['PL', '+48', 'Poland'],
            ['RU', '+7', 'Russia'],
            ['UA', '+380', 'Ukraine'],
            ['TR', '+90', 'Turkey'],
            ['AE', '+971', 'United Arab Emirates'],
            ['IN', '+91', 'India'],
            ['CN', '+86', 'China'],
            ['JP', '+81', 'Japan'],
            ['AU', '+61', 'Australia'],
            ['BR', '+55', 'Brazil'],
            ['MX', '+52', 'Mexico'],
            ['ZA', '+27', 'South Africa'],
        ];

        return array_map(
            fn (array $row): array => [
                'code' => $row[0],
                'dial' => $row[1],
                'name' => $row[2],
                'flag' => self::flag($row[0]),
            ],
            $rows,
        );
    }

    public static function flag(string $code): string
    {
        $code = strtoupper($code);
        if (strlen($code) !== 2) {
            return '';
        }

        $flag = '';
        foreach (str_split($code) as $char) {
            $flag .= mb_chr(0x1F1E6 + ord($char) - 65, 'UTF-8');
        }

        return $flag;
    }

    /**
     * Принимает строки ISO-кодов или массивы с ключами code/iso, dial, name, flag.
     *
     * @param  array<int|string, mixed>  $countries
     * @return array<int, array{code: string, dial: string, name: string, flag: string}>
     */
    public static function normalize(array $countries): array
    {
        $defaults = self::all();
        if ($countries === []) {
            return $defaults;
        }

        $lookup = [];
        foreach ($defaults as $country) {
            $lookup[$country['code']] = $country;
        }

        $out = [];
        foreach ($countries as $item) {
            if (is_string($item)) {
                $code = strtoupper($item);
                if (isset($lookup[$code])) {
                    $out[] = $lookup[$code];
                }

                continue;
            }

            if (! is_array($item)) {
                continue;
            }

            $code = strtoupper((string) ($item['code'] ?? $item['iso'] ?? ''));
            if ($code === '') {
                continue;
            }

            $base = $lookup[$code] ?? [];
            $out[] = [
                'code' => $code,
                'dial' => (string) ($item['dial'] ?? $base['dial'] ?? ''),
                'name' => (string) ($item['name'] ?? $base['name'] ?? $code),
                'flag' => (string) ($item['flag'] ?? $base['flag'] ?? self::flag($code)),
            ];
        }

        return $out !== [] ? $out : $defaults;
    }
}
