<?php

use App\Support\Money;

it('formats rupiah with Indonesian thousands separators', function () {
    expect(Money::format(35000))->toBe('Rp 35.000');
});
