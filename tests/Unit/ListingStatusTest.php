<?php

use App\Models\Listing;

test('statusFromDiff robežvērtības', function () {
    expect(Listing::statusFromDiff(-10))->toBe('taisnīga')
        ->and(Listing::statusFromDiff(-10.1))->toBe('lēta')
        ->and(Listing::statusFromDiff(10))->toBe('taisnīga')
        ->and(Listing::statusFromDiff(10.1))->toBe('dārga')
        ->and(Listing::statusFromDiff(0))->toBe('taisnīga');
});
