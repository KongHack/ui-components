<?php

declare(strict_types=1);

namespace GCWorld\UIComponents;

enum Action: string
{
    case View = 'view';
    case Manage = 'manage';
    case Add = 'add';
    case Edit = 'edit';
    case Save = 'save';
    case Delete = 'delete';
    case Cancel = 'cancel';
    case Download = 'download';
    case Search = 'search';
    case Confirm = 'confirm';
    case Help = 'help';

    public function definition(): Definition
    {
        return match ($this) {
            self::View => new Definition('View details', 'eye'),
            self::Manage => new Definition('View & manage', 'pen-to-square'),
            self::Add => new Definition('Add', 'plus', Tone::Success),
            self::Edit => new Definition('Edit', 'pen'),
            self::Save => new Definition('Save', 'floppy-disk', Tone::Success),
            self::Delete => new Definition('Delete', 'trash', Tone::Danger),
            self::Cancel => new Definition('Cancel', 'xmark', Tone::Secondary),
            self::Download => new Definition('Download', 'download'),
            self::Search => new Definition('Search', 'magnifying-glass'),
            self::Confirm => new Definition('Confirm', 'check', Tone::Success),
            self::Help => new Definition('Help', 'circle-question', Tone::Info),
        };
    }
}
