<?php

namespace Splicewire\Beam\Threads\Data;

use Splicewire\Beam\Threads\Enums\SegmentKind;

/**
 * A tool call or tool result in a message's content. Threads owns this vocabulary: ADR-0227 decision 4 amends
 * ADR-0174 decision 3, and the conversation store that writes these segments lives here. It came from tower's
 * `Splicewire\Tower\Services\Chat\ToolSegment` (laravel-ai-stack 14), which is now a thin alias of this class.
 *
 * STORED SHAPE (unchanged by the move, so no stored Message needs a migration):
 *  - the neutral `kind` stays {@see SegmentKind::Text} with an EMPTY `body`, so the message's derived text
 *    accessor (which joins `text` bodies) picks up nothing from a tool segment, and the neutral `kind` is never
 *    given a value outside its vocabulary;
 *  - `tool_kind` (string): the discriminator, `tool_call` or `tool_result`, that a consumer keys on;
 *  - `tool_id` (string|null): the provider's tool-call id, which pairs a call with its result;
 *  - `tool_name` (string|null): the invoked tool's name;
 *  - `tool_arguments` (mixed|null): for `tool_call`, the decoded arguments the model passed;
 *  - `tool_result` (mixed|null): for `tool_result`, the tool's returned output.
 *
 * The neutral message schema's `Segment` object does not set `additionalProperties: false`, so the extra keys
 * validate. Threads still requires no model-provider package: the builders take plain values.
 *
 * House style: NO `final`, NO `readonly`.
 */
class ToolSegment extends Segment
{
    public const KIND_CALL = 'tool_call';

    public const KIND_RESULT = 'tool_result';

    public function __construct(
        public string $tool_kind,
        public ?string $tool_id = null,
        public ?string $tool_name = null,
        public mixed $tool_arguments = null,
        public mixed $tool_result = null,
    ) {
        parent::__construct(kind: SegmentKind::Text, body: '');
    }

    /** A `tool_call` segment carrying the model's tool invocation. */
    public static function call(string $toolId, string $toolName, mixed $arguments): static
    {
        return new static(tool_kind: self::KIND_CALL, tool_id: $toolId, tool_name: $toolName, tool_arguments: $arguments);
    }

    /** A `tool_result` segment carrying the tool's returned output. */
    public static function result(string $toolId, string $toolName, mixed $result): static
    {
        return new static(tool_kind: self::KIND_RESULT, tool_id: $toolId, tool_name: $toolName, tool_result: $result);
    }
}
