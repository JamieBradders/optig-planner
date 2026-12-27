<?php

use App\Models\User;

const DIALOG = '[role="dialog"]';

// Every address leads to setup until there is an account.
beforeEach(fn () => User::factory()->create());

test('a device set to dark sees the light theme', function () {
    $page = visit('/look')->inDarkMode();

    expect($page->script(styleOf('body', 'backgroundColor')))->toBe('rgb(255, 255, 255)')
        ->and($page->script(styleOf('body', 'color')))->toBe('rgb(36, 36, 34)')
        ->and($page->script(styleOf('body', 'colorScheme')))->toBe('light');
});

test('the fonts come from the app and nothing comes from another service', function () {
    $page = visitOnDesktop('/look')->assertSee('Shared controls');

    $fonts = $page->script("document.fonts.ready.then(() => Array.from(document.fonts).filter((font) => font.status === 'loaded').map((font) => font.family.replaceAll('\"', '')))");
    $otherHosts = $page->script("performance.getEntriesByType('resource').map((entry) => new URL(entry.name)).filter((url) => url.protocol.startsWith('http') && url.host !== location.host).map((url) => url.href)");

    expect($fonts)->toContain('Inter Variable', 'DM Sans Variable')
        ->and($otherHosts)->toBe([]);
});

test('a form is a 460px dialog on a desktop', function () {
    $page = visitOnDesktop('/look')->click('New event')->assertVisible(DIALOG);

    expect($page->script(measure(DIALOG, 'width')))->toEqual(460)
        ->and($page->script(measure(DIALOG, 'top')))->toEqual(72);
});

test('a form is a sheet from the bottom on a phone', function () {
    $page = visitOnPhone('/look')->click('New event')->assertVisible(DIALOG);
    waitForAnimations($page);

    expect($page->script(measure(DIALOG, 'width')))->toEqual(390)
        ->and($page->script(measure(DIALOG, 'bottom')))->toEqual(844)
        ->and($page->script(styleOf(DIALOG, 'borderTopLeftRadius')))->toBe('16px');
});

test('a form closes with Escape and gives focus back', function () {
    visitOnDesktop('/look')
        ->click('New event')
        ->assertVisible(DIALOG)
        ->keys('#title', 'Escape')
        ->assertMissing(DIALOG)
        ->assertScript('document.activeElement.innerText', 'New event');
});

test('a form shows what to fix beside the field', function () {
    visitOnDesktop('/look')
        ->click('New event')
        ->click('Add event')
        ->assertSee('Say what’s happening.')
        ->assertScript("document.getElementById(document.querySelector('#title').getAttribute('aria-describedby')).innerText", 'Say what’s happening.')
        ->assertAttribute('#title', 'aria-invalid', 'true');
});

test('several people can be chosen, by mouse or keyboard', function () {
    $page = visitOnDesktop('/look')->click('New event');
    $checked = "Array.from(document.querySelectorAll('[role=\"dialog\"] input[type=checkbox]:checked')).map((input) => input.closest('label').innerText.split('\\n').pop()).join()";

    $page->assertScript($checked, 'Sam')
        ->click(DIALOG.' label:has-text("Theo")')
        ->assertScript($checked, 'Sam,Theo')
        ->keys(DIALOG.' label:has-text("Priya") input', 'Space')
        ->assertScript($checked, 'Sam,Priya,Theo');
});

test('the people filter shows one person at a time', function () {
    $pressed = "Array.from(document.querySelectorAll('[aria-label=\"Whose events to show\"] [aria-pressed=\"true\"]')).map((button) => button.innerText.split('\\n').pop()).join()";

    visitOnDesktop('/look')
        ->assertScript($pressed, 'Everyone')
        ->click('[aria-label="Whose events to show"] button:has-text("Nora")')
        ->assertScript($pressed, 'Nora')
        ->click('[aria-label="Whose events to show"] button:has-text("Everyone")')
        ->assertScript($pressed, 'Everyone');
});

test('progress always says how much is done', function () {
    visitOnDesktop('/look')
        ->assertSeeIn('[data-test="progress"]', '2 of 3')
        ->assertSeeIn('[data-test="progress"]', 'All done');
});

test('people who share a first letter have two-letter avatars', function () {
    visitOnDesktop('/look')->assertScript(
        "Array.from(document.querySelectorAll('[data-test=\"shared-initials\"] [data-slot=\"avatar\"]')).map((avatar) => avatar.innerText).join()",
        'Na,No,T',
    );
});

test('something that cannot be undone asks first, with Cancel focused', function () {
    visitOnDesktop('/look')
        ->click('Remove Nora')
        ->assertVisible('[role="alertdialog"]')
        ->assertScript('document.activeElement.innerText', 'Cancel')
        ->keys('[role="alertdialog"]', 'Escape')
        ->assertMissing('[role="alertdialog"]')
        ->assertScript('document.activeElement.innerText', 'Remove Nora');
});

test('every control is at least 44px high on a phone', function (?string $open) {
    $page = visitOnPhone('/look')->assertSee('Shared controls');

    if ($open !== null) {
        $page->click($open)->assertVisible('[role="dialog"], [role="alertdialog"], [role="menu"]');
        waitForAnimations($page);
    }

    // A control's hit area is what counts, so a small tick box passes when its 44px row can be tapped.
    $tooSmall = $page->script(<<<'JS'
        Array.from(document.querySelectorAll('button, input:not([aria-hidden]), select, a, [role="menuitem"]'))
            .filter((control) => !document.querySelector('[role="dialog"], [role="alertdialog"], [role="menu"]') || control.closest('[role="dialog"], [role="alertdialog"], [role="menu"]'))
            .map((control) => control.closest('label') ?? control)
            .filter((control) => control.getBoundingClientRect().height < 44)
            .map((control) => control.outerHTML.slice(0, 200))
        JS);

    expect($tooSmall)->toBe([]);
})->with([
    'the page' => [null],
    'a form' => ['New event'],
    'a confirmation' => ['Remove Nora'],
    'a menu' => ['[aria-label="Actions for Nora"]'],
]);

test('controls show their focus', function (string $selector) {
    $page = visitOnDesktop('/look')->assertSee('Shared controls');
    // Focus counts as visible only once someone has used the keyboard.
    $page->keys('[aria-label="Actions for Nora"]', 'Tab');
    $page->script("document.querySelector('{$selector}').focus()");

    expect($page->script(styleOf($selector, 'outlineStyle')))->toBe('solid')
        ->and($page->script(styleOf($selector, 'outlineWidth')))->toBe('2px')
        ->and($page->script(styleOf($selector, 'outlineColor')))->toBe('rgb(59, 120, 196)');
})->with([
    'a button' => '[data-test="buttons"] button',
    'a tick box' => '[role="checkbox"]',
    'a person in the filter' => '[aria-label="Whose events to show"] button',
    'a menu button' => '[aria-label="Actions for Nora"]',
]);

test('all sixteen people have a different avatar and dot', function () {
    $page = visitOnDesktop('/look');

    foreach (['[data-slot="avatar"]', '[data-test="dot"]'] as $part) {
        $colours = $page->script("Array.from(document.querySelectorAll('[data-test=\"colours\"] {$part}')).map((element) => getComputedStyle(element).backgroundColor)");

        expect($colours)->toHaveCount(16)->and(array_unique($colours))->toHaveCount(16);
    }
});

test('the page works without errors at both sizes', function () {
    visitOnPhone('/look')->assertNoSmoke();
    visitOnDesktop('/look')->assertNoSmoke()->assertNoAccessibilityIssues();
});

test('a form has a Close button in its top corner', function (string $visit) {
    $page = $visit('/look')->click('New event')->assertVisible(DIALOG);
    waitForAnimations($page);
    $close = DIALOG.' [aria-label="Close"]';

    expect($page->script(measure($close, 'top')))->toBeGreaterThan($page->script(measure(DIALOG, 'top')))
        ->and($page->script(measure($close, 'right')))->toBeLessThan($page->script(measure(DIALOG, 'right')));

    $page->click($close)->assertMissing(DIALOG);
})->with([
    'a phone' => 'visitOnPhone',
    'a desktop' => 'visitOnDesktop',
]);

test('a long name fits in a confirmation', function () {
    $page = visitOnPhone('/look')->click('A long name')->assertVisible('[role="alertdialog"]');
    waitForAnimations($page);

    $buttons = $page->script("Array.from(document.querySelectorAll('[role=\"alertdialog\"] button')).map((button) => { const { left, right } = button.getBoundingClientRect(); return left >= 0 && right <= 390 && button.scrollWidth <= button.clientWidth; })");

    expect($buttons)->toBe([true, true]);
});

test('a long name does not widen the page of a large family', function (string $visit) {
    $page = $visit('/look')->assertSee('Shared controls');
    $chip = '[aria-label="A family of sixteen"] button[aria-pressed="true"]';

    expect($page->script('document.documentElement.scrollWidth - document.documentElement.clientWidth'))->toBe(0)
        ->and($page->script(measure($chip, 'width')))->toBeLessThanOrEqual(240);
})->with(['a phone' => 'visitOnPhone', 'a desktop' => 'visitOnDesktop']);

test('focus returns even where clicking a button does not focus it, as in Safari', function () {
    $page = visitOnDesktop('/look')->assertSee('Shared controls');
    $page->script("document.addEventListener('mousedown', (event) => event.preventDefault(), true)");

    $page->click('New event')
        ->assertVisible(DIALOG)
        ->keys('#title', 'Escape')
        ->assertMissing(DIALOG)
        ->assertScript('document.activeElement.innerText', 'New event');
});

test('nothing moves for someone who prefers reduced motion', function () {
    $page = visit('/look', ['reducedMotion' => 'reduce'])->resize(390, 844)->click('New event')->assertVisible(DIALOG);

    expect((float) $page->script("parseFloat(getComputedStyle(document.querySelector('".DIALOG."')).animationDuration)"))->toBeLessThan(0.001);

    $page->keys('#title', 'Escape')->assertMissing(DIALOG)->click('[aria-label="Actions for Nora"]')->assertVisible('[role="menu"]');

    expect((float) $page->script("parseFloat(getComputedStyle(document.querySelector('[role=\"menu\"]')).animationDuration)"))->toBeLessThan(0.001);
});
