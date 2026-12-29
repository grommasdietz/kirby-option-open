<?php

namespace GrommasDietz\Open\Field {
    use Kirby\Form\Field\ButtonsField;
    use Kirby\Form\Field\FileListField;
    use Kirby\Form\Field\FilePickerField;
    use Kirby\Form\Field\PageListField;
    use Kirby\Form\Field\PagePickerField;

    // Aliases that the plugin creates at runtime for the registered fields,
    // see Fields::extend()
    class ButtonsFieldParent extends ButtonsField
    {
    }

    class FileListFieldParent extends FileListField
    {
    }

    class FilePickerFieldParent extends FilePickerField
    {
    }

    class PageListFieldParent extends PageListField
    {
    }

    class PagePickerFieldParent extends PagePickerField
    {
    }
}
