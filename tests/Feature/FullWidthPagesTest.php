<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * No empty band on the right (owner, 2026-11-17, on Mga Abiso: "i do not want
 * that empty spaces on the right side ... fix also similar screens all
 * throughout the system"). A page's content spans the width beside the menu;
 * reading text that would run too long is set in columns instead of being
 * held to a narrow strip. Found by measuring every page and tab at 1440 px.
 */
class FullWidthPagesTest extends TestCase
{
    private function source(string $path): string
    {
        return file_get_contents(base_path($path));
    }

    /** 2026-11-17: the CIO dashboard said "Live counts" over an empty band (no count for its role). */
    public function test_a_role_without_counts_gets_no_empty_count_grid(): void
    {
        $dash = $this->source('resources/views/admin/dashboard.blade.php');
        $cond = "\$store.session.can('constituents') || \$store.session.can('dokyu') || \$store.session.can('tulong')";
        // No sub line over the counts at all since 2026-12-02 (owner: no sub texts under titles).
        $this->assertStringNotContainsString('Live counts, updated as they change.', $dash);
        $this->assertStringContainsString('<div x-show="'.$cond.'" class="bento-flat grid gap-4 grid-cols-2', $dash);
        // The requests row only with Dokyu or Tulong (18 Nov: a residents-only
        // account read "No open requests" forever beside one stretched tile).
        $this->assertStringContainsString('<div x-show="hasCounts" class="bento-flat @container grid gap-5 grid-cols-[repeat(auto-fit,minmax(300px,1fr))]">', $dash);
        // A row of one card spans the page: Needs your action alone is not held to two fifths.
        $this->assertStringContainsString("<x-admin.dashboards.action-list class=\"bt bt-c4 bt-o4\" ::class=\"hasCounts ? 'xl:col-span-2' : 'xl:col-span-5'\" />", $dash);
    }

    /** 4 Dec 2026: Staff access sat at max-w-3xl beside an empty band; the dashboards' long lists left the cards beside them half empty. */
    public function test_cards_span_the_page_and_list_cards_scroll_in_their_row(): void
    {
        $staff = $this->source('resources/views/admin/staff-access.blade.php');
        $this->assertDoesNotMatchRegularExpression('/class="[^"]*max-w-[2-6]xl/', $staff);
        $this->assertStringContainsString('<div x-show="!denied" class="space-y-4">', $staff);

        $css = $this->source('resources/css/app.css');
        $this->assertStringContainsString('.card-row > .list-cell { height: 0; min-height: max(100%, 20rem); }', $css);
        $this->assertStringContainsString('.card-flow > * { flex: 1 1 var(--card-flow-min, 18rem); min-width: 0; }', $css);

        foreach (['desk', 'department', 'records', 'balita', 'barangay'] as $view) {
            $this->assertStringContainsString('card-row grid', $this->source("resources/views/components/admin/dashboards/{$view}.blade.php"), $view);
        }
        $this->assertStringContainsString("{{ \$attributes->merge(['class' => 'list-cell min-h-0']) }}", $this->source('resources/views/components/admin/dashboards/action-list.blade.php'));
    }
}
