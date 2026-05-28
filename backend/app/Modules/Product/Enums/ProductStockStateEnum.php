<?php

namespace App\Modules\Product\Enums;

enum ProductStockStateEnum: string
{
    case OUT_OF_STOCK = 'out_of_stock';
    case IN_STOCK_MIN = 'in_stock_min';
    case IN_STOCK_AVERAGE = 'in_stock_average';
    case IN_STOCK_MAX = 'in_stock_max';

    public function label(): string
    {
        return match ($this) {
            self::OUT_OF_STOCK => 'Нет в наличии',
            self::IN_STOCK_MIN => 'Мало',
            self::IN_STOCK_AVERAGE => 'Средне',
            self::IN_STOCK_MAX => 'Много',
        };
    }

    public static function title(int $stock): string
    {
        if ($stock === 0) {
            return self::OUT_OF_STOCK->label();
        }

        if ($stock > 0 && $stock <= 5) {
            return self::IN_STOCK_MIN->label();
        }

        if ($stock > 5 && $stock <= 50) {
            return self::IN_STOCK_AVERAGE->label();
        }

        return self::IN_STOCK_MAX->label();
    }
}
