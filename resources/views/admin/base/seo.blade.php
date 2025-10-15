<div class="card mb-4">
    <div class="card-header">Seo Setting</div>
    <div class="card-body">

        <input type="hidden" name="relation[seo][post_id]" value="{{ $id }}">
        <input type="hidden" name="relation[seo][id]" value="{{ isset($record->seo->id) ? $record->seo->id : '' }}">

        @row([
            'type' => 'textinput',
            'has_language' => true,
            'field' => 'title',
            'relation' => 'seo',
        ])

        @row([
            'type' => 'textarea',
            'has_language' => true,
            'field' => 'description',
            'relation' => 'seo',
        ])

        @row([
            'type' => 'image-upload',
            'field' => 'og_image',
            'title' => 'OG Image',
            'relation' => 'seo',
            'remark' => 'If you want to the OG image successfully displayed in WhatsApp during sharing, please make sure the image size below 300KB.'
        ])

    </div>
</div>