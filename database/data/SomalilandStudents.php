<?php

namespace Database\Data;

final class SomalilandStudents
{
    public const ADDRESS = 'Hargeisa, Somaliland';

    /**
     * @return list<array{name: string, email: string}>
     */
    public static function records(): array
    {
        $names = [
            'Mohamed Abdi Hassan',
            'Ayaan Ibrahim Ali',
            'Khadija Mohamed Omar',
            'Abdillahi Saed Yusuf',
            'Hodan Ahmed Jama',
            'Zeinab Mohamud Ismail',
            'Ibrahim Ali Warsame',
            'Fadumo Hassan Aden',
            'Yunus Omar Abdi',
            'Maryam Sheikh Duale',
        ];

        return array_map(
            fn (string $name, int $index) => [
                'name' => $name,
                'email' => self::emailForName($name),
                'address' => self::ADDRESS,
                'phone' => sprintf('063430%04d', $index + 1),
                'photo' => null,
            ],
            $names,
            array_keys($names),
        );
    }

    public static function emailForName(string $name): string
    {
        $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '.', trim($name)) ?? '');
        $slug = trim($slug, '.');

        return $slug.'@hargeisa.edu.sl';
    }
}
