<?php

use Splicewire\Beam\Threads\Data\Segment;
use Splicewire\Beam\Threads\Data\ToolSegment;
use Splicewire\Beam\Threads\Enums\SegmentKind;

/**
 * Threads owns the tool segment (ADR-0227 decision 4, which amends ADR-0174 decision 3). The STORED shape is
 * the one tower's own class wrote before the move: a `text` segment with an empty body plus the `tool_*` keys.
 * `tests/Fixtures/stored-tool-message.json` was dumped from tower's class at tower a49cd49c, the last commit
 * before the move, so it is the shape every Message stored before the change holds. If this test needs a fixture
 * edit, the change has altered the stored shape, and every stored tool segment would read back differently.
 */
function storedToolMessage(): array
{
    return json_decode((string) file_get_contents(__DIR__.'/../Fixtures/stored-tool-message.json'), true);
}

it('builds a tool call as a text segment with no prose', function () {
    $segment = ToolSegment::call('call-1', 'search', ['query' => 'pricing']);

    expect($segment)->toBeInstanceOf(Segment::class)
        ->and($segment->kind)->toBe(SegmentKind::Text)
        ->and($segment->body)->toBe('')
        ->and($segment->tool_kind)->toBe(ToolSegment::KIND_CALL)
        ->and($segment->tool_id)->toBe('call-1')
        ->and($segment->tool_name)->toBe('search')
        ->and($segment->tool_arguments)->toBe(['query' => 'pricing'])
        ->and($segment->tool_result)->toBeNull();
});

it('builds a tool result as a text segment with no prose', function () {
    $segment = ToolSegment::result('call-1', 'search', '## Hit');

    expect($segment->kind)->toBe(SegmentKind::Text)
        ->and($segment->body)->toBe('')
        ->and($segment->tool_kind)->toBe(ToolSegment::KIND_RESULT)
        ->and($segment->tool_arguments)->toBeNull()
        ->and($segment->tool_result)->toBe('## Hit');
});

it('writes exactly the stored shape tower wrote before the move, key order included', function () {
    [, $call, $result] = storedToolMessage()['content'];

    expect(ToolSegment::call('call-1', 'search', ['query' => 'pricing'])->toArray())->toBe($call)
        ->and(ToolSegment::result('call-1', 'search', '## Hit')->toArray())->toBe($result);
});

it('reads a tool segment stored before the move back unchanged', function () {
    foreach (array_slice(storedToolMessage()['content'], 1, 2) as $raw) {
        $segment = ToolSegment::from($raw);

        expect($segment->toArray())->toBe($raw);
    }
});

it('keeps the neutral kind vocabulary at text and reference', function () {
    // A tool segment is told apart by tool_kind, never by a third SegmentKind case.
    expect(array_map(fn (SegmentKind $k) => $k->value, SegmentKind::cases()))->toBe(['text', 'reference']);
});
