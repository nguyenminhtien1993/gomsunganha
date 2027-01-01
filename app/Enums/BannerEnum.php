<?php

namespace App\Enums;

enum BannerEnum: string
{
    case AUTO = 'auto';
    case STATIC = 'static';

    /**
     * Lấy danh sách value (dùng cho select option)
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Lấy danh sách dạng key => value
     */
    public static function options(): array
    {
        return [
            self::AUTO->value => 'Tự động',
            self::STATIC->value => 'Cố định',
        ];
    }

    /**
     * Lấy label hiển thị
     */
    public function label(): string
    {
        return match ($this) {
            self::AUTO => 'Tự động',
            self::STATIC => 'Cố định',
        };
    }
}