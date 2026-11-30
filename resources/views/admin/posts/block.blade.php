@php
    $type = $block['type'];

    $existingBlock = !empty($block['id'])
        ? $savedBlocks->firstWhere('id', $block['id'])
        : null;

    $imageUrl = $existingBlock?->image
        ? asset('storage/' . $existingBlock->image)
        : '';
@endphp

<div
    class="st-block"
    data-block
    data-type="{{ $type }}"
>
    <input
        type="hidden"
        data-field="type"
        name="blocks[{{ $index }}][type]"
        value="{{ $type }}"
    >

    @if ($existingBlock)
        <input
            type="hidden"
            data-field="id"
            name="blocks[{{ $index }}][id]"
            value="{{ $existingBlock->id }}"
        >
    @endif

    <div class="st-block-heading">
        <strong>
            {{ $type === 'paragraph'
                ? 'Text editor'
                : ucfirst($type) }}
        </strong>

        <div>
            <button
                type="button"
                data-action="up"
                aria-label="Move block up"
            >
                ↑
            </button>

            <button
                type="button"
                data-action="down"
                aria-label="Move block down"
            >
                ↓
            </button>

            <button
                type="button"
                data-action="delete"
            >
                Delete
            </button>
        </div>
    </div>

    @if ($type === 'paragraph')

        <textarea
            hidden
            data-body
            data-field="content"
            name="blocks[{{ $index }}][content]"
        >{{ $block['content'] ?? '' }}</textarea>

        <div class="st-quill"></div>

    @elseif ($type === 'heading')

        <label>
            Heading

            <textarea
                rows="2"
                data-field="content"
                name="blocks[{{ $index }}][content]"
            >{{ $block['content'] ?? '' }}</textarea>
        </label>

    @elseif ($type === 'image')

        <label>
            Upload image

            <input
                type="file"
                accept="image/*"
                data-image-input
                data-field="image"
                name="blocks[{{ $index }}][image]"
            >
        </label>

        <img
            class="st-preview"
            alt="Content image preview"
            data-image-preview
            data-original="{{ $imageUrl }}"

            @if ($imageUrl)
                src="{{ $imageUrl }}"
            @else
                hidden
            @endif
        >

        <label>
            Image alt text

            <input
                type="text"
                data-field="image_alt"
                name="blocks[{{ $index }}][image_alt]"
                maxlength="255"
                value="{{ $block['image_alt'] ?? '' }}"
            >
        </label>

        <label>
            Photo credit

            <input
                type="text"
                data-field="photo_credit"
                name="blocks[{{ $index }}][photo_credit]"
                maxlength="255"
                value="{{ $block['photo_credit'] ?? '' }}"
            >
        </label>

    @elseif ($type === 'youtube')

        <label>
            YouTube iframe or URL

            <textarea
                rows="4"
                data-youtube
                data-field="content"
                name="blocks[{{ $index }}][content]"
                placeholder="Paste a YouTube URL or iframe"
            >{{ $block['content'] ?? '' }}</textarea>
        </label>

        <div
            data-embed-preview
            hidden
        ></div>

    @endif
</div>