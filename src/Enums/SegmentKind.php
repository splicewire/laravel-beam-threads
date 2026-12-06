<?php

namespace Splicewire\Beam\Threads\Enums;

/**
 * The NEUTRAL-BASE segment kinds (threads-substrate PRD §2.4, ADR-0174 §3) — the closed vocabulary of
 * positional content a beam message admits at the free tier:
 *
 *  - `text`      — a run of message prose. Its `body` is plain text by default; a completed segment MAY
 *                  carry an optional blockdoc rich-text render inside `body` (blockdoc is DEMOTED to this
 *                  role only — it is NOT the content model; ADR-0174 §3).
 *  - `reference` — an inline positional POINTER-marker (a citation marker): an `id` + `label` that points
 *                  OUT to a folded `reference` RECORD in the message's `references` collection (ADR-0174 §4).
 *                  The marker is the positional half; the record is the out-of-band half. Splitting them
 *                  fixes chat-core's "floating tagalong" double-model (two roles collapsed into one).
 *
 * NOT A KIND — `tool_call` / `tool_result`: a tool step is a {@see \Splicewire\Beam\Threads\Data\ToolSegment},
 * a `text` segment with an empty body told apart by its `tool_kind` field. Threads owns it (ADR-0227 decision 4
 * amends ADR-0174 §3), and this vocabulary stays `text` + `reference`, so the stored shape needs no migration.
 *
 * The kind is a plain backed string enum (no `final`, house style) so a segment round-trips through the
 * JSON payload as its stable string token.
 */
enum SegmentKind: string
{
    /** A run of message prose (optionally a blockdoc rich-text render in its body). */
    case Text = 'text';

    /** An inline positional pointer-marker (citation marker) → a folded `references` record. */
    case Reference = 'reference';
}
