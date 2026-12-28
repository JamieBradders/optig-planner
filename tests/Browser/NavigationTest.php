<?php

use App\Models\User;

const PAGES = ['Today', 'Calendar', 'Chores', 'Lists', 'Family'];
const NAV = 'nav[aria-label="Main"]';
// Both sizes' navigation is on the page, and only one of them is shown.
const VISIBLE_NAV = NAV.':visible';
const TITLE = 'main > header > h1';
const DOCUMENTATION = 'a[href="https://github.com/JamieBradders/optigo-planner#readme"]';

beforeEach(fn () => $this->actingAs(User::factory()->create(['name' => 'Sam'])));

/** A script that finds the links in the navigation someone can see, in order. */
function shownLinks(string $selector = 'a'): string
{
    return "Array.from(document.querySelectorAll('".NAV." {$selector}')).filter((link) => link.checkVisibility())";
}

/** A script that lists the names of the links in the navigation someone can see, in order. */
function visibleLinks(string $selector = 'a'): string
{
    return shownLinks($selector).'.map((link) => link.innerText.trim()).join()';
}

test('someone can move between the pages', function (string $visit) {
    $page = $visit('/today');

    // Ends on Today, so that every link is followed from another page.
    foreach (['Calendar', 'Chores', 'Lists', 'Family', 'Today'] as $name) {
        $page->click(VISIBLE_NAV.' a:has-text("'.$name.'")')
            ->assertPathIs('/'.strtolower($name))
            ->assertSeeIn(TITLE, $name)
            ->assertTitleContains($name)
            ->assertScript(visibleLinks('[aria-current="page"]'), $name);
    }

    $page->assertNoSmoke();
})->with(['a phone' => 'visitOnPhone', 'a desktop' => 'visitOnDesktop']);

test('the tabs stay along the bottom of a phone, in order and easy to tap', function () {
    $page = visitOnPhone('/today')->assertScript(visibleLinks(), implode(',', PAGES));

    expect($page->script(measure(NAV, 'bottom')))->toEqual(844)
        ->and($page->script(measure(NAV, 'width')))->toEqual(390)
        ->and($page->script(shownLinks().'.every((tab) => tab.getBoundingClientRect().height >= 52)'))->toBeTrue()
        ->and($page->script(styleOf(NAV.' a', 'fontSize')))->toBe('12px')
        ->and($page->script('document.documentElement.scrollHeight'))->toBe(844);

    // A long page scrolls behind the tabs, and its end is not hidden by them.
    $page->script("document.querySelector('main').insertAdjacentHTML('beforeend', '<div id=\"long\" style=\"height: 3000px; flex: none\"></div>')");
    expect($page->script(measure(NAV, 'bottom')))->toEqual(844);
    $page->script('window.scrollTo(0, document.documentElement.scrollHeight)');
    expect($page->script(measure('#long', 'bottom')))->toBeLessThanOrEqual($page->script(measure(NAV, 'top')));
});

test('a phone has no sidebar, and finds the documentation in Family', function () {
    visitOnPhone('/family')
        ->assertNotPresent('[data-sidebar="sidebar"]')
        ->assertMissing('[data-sidebar="trigger"]')
        ->assertVisible('main '.DOCUMENTATION);
});

test('the sidebar is flush to the page, 252px wide and in the design\'s order', function () {
    $page = visitOnDesktop('/today')->assertScript(visibleLinks(), implode(',', PAGES));
    $sidebar = '[data-sidebar="sidebar"]';

    expect($page->script(measure($sidebar, 'left')))->toEqual(0)
        ->and($page->script(measure('main', 'left')))->toEqual(252)
        ->and($page->script(measure('main', 'top')))->toEqual(0)
        ->and($page->script(measure(NAV.' a', 'height')))->toEqual(32)
        ->and($page->script("document.querySelector('{$sidebar}').innerText.split('\\n').filter(Boolean).join()"))
        ->toBe('OptiGo Planner,OptiGo. Planner,Today,Calendar,Chores,Lists,Family,Documentation,S,Sam');
});

test('the sidebar collapses to icons, still reaches every page, and stays collapsed', function () {
    $sidebar = '[data-sidebar="sidebar"]';
    $page = visitOnDesktop('/today')
        ->assertAttribute('[data-sidebar="trigger"]', 'aria-expanded', 'true')
        ->click('Show or hide the sidebar')
        ->assertAttribute('[data-sidebar="trigger"]', 'aria-expanded', 'false');
    waitForAnimations($page);

    expect($page->script(measure($sidebar, 'width')))->toBeLessThan(60);

    // Each row is an icon that can be seen, and keeps its name for screen readers.
    $icons = shownLinks().".filter((link) => link.querySelector('svg').checkVisibility({ opacityProperty: true }) && link.getBoundingClientRect().width === 32).map((link) => link.textContent).join()";
    $page->assertScript($icons, implode(',', PAGES));

    $page->click(VISIBLE_NAV.' a:has-text("Family")')->assertPathIs('/family')->refresh();

    expect($page->script(measure($sidebar, 'width')))->toBeLessThan(60);

    $page->click('Show or hide the sidebar')->assertAttribute('[data-sidebar="trigger"]', 'aria-expanded', 'true')->assertNoJavaScriptErrors();
});

test('the documentation opens in a new tab from the sidebar', function () {
    visitOnDesktop('/today')
        ->assertVisible('[data-sidebar="sidebar"] '.DOCUMENTATION)
        ->assertAttribute('[data-sidebar="sidebar"] '.DOCUMENTATION, 'target', '_blank');
});

test('the user in the sidebar opens a menu', function () {
    visitOnDesktop('/today')
        ->assertDontSee('Sign out')
        ->click('@sidebar-menu-button')
        ->assertSee('Sign out')
        ->assertNoJavaScriptErrors();
});

test('the navigation works with a keyboard', function (string $visit) {
    $page = $visit('/today');
    $focused = 'document.activeElement.innerText.trim()';

    $page->assertVisible(VISIBLE_NAV)->keys(VISIBLE_NAV.' a:has-text("Today")', 'Tab')
        ->assertScript($focused, 'Calendar')
        ->assertScript('getComputedStyle(document.activeElement).outlineStyle', 'solid')
        ->assertScript('getComputedStyle(document.activeElement).outlineWidth', '2px')
        ->assertScript('getComputedStyle(document.activeElement).outlineColor', 'rgb(59, 120, 196)')
        ->keys(VISIBLE_NAV.' a:has-text("Calendar")', 'Enter')
        ->assertPathIs('/calendar')
        ->assertScript(visibleLinks('[aria-current="page"]'), 'Calendar')
        ->assertNoJavaScriptErrors();
})->with(['a phone' => 'visitOnPhone', 'a desktop' => 'visitOnDesktop']);

test('an empty page is accessible', function (string $visit, string $path) {
    $page = $visit($path)->assertVisible(TITLE)->assertNoAccessibilityIssues();

    expect($page->script("document.querySelectorAll('h1').length"))->toBe(1)
        ->and($page->script('document.documentElement.scrollWidth - document.documentElement.clientWidth'))->toBe(0);
})->with(['a phone' => 'visitOnPhone', 'a desktop' => 'visitOnDesktop'])->with(['/today', '/family']);
