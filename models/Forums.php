<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Models;

use \Components\Psrsearch\Models;

include_once __DIR__ . DS . 'Database.php';

class Forums
{
    static function create_section($alias, $title)
    {
        $forum = new Manager('psrsearch', 0);

        $fields = array();
        $fields['id'] = '';
        $fields['scope'] = $forum->get('scope');
        $fields['scope_id'] = $forum->get('scope_id');
        $fields['access'] = '1';
        $fields['state'] = '1';
        $fields['title'] = $title;
        $fields['alias'] = $alias;

        $fields = array_map('trim', $fields);

        // Instantiate a new table row and bind the incoming data
        $section = Section::oneOrNew($fields['id'])->set($fields);

        // Check for alias duplicates
        if (!$section->isUnique())
        {
            Notify::error(Lang::txt('COM_FORUM_ERROR_SECTION_ALREADY_EXISTS'));
        }

        // Store new content
        if (!$section->save())
        {
            Notify::error($section->getError());
        }

        // Log activity
        Event::trigger('system.logActivity', [
            'activity' => [
                'action'      => ($fields['id'] ? 'updated' : 'created'),
                'scope'       => 'forum.section',
                'scope_id'    => $section->get('id'),
                'description' => Lang::txt('COM_FORUM_ACTIVITY_SECTION_' . ($fields['id'] ? 'UPDATED' : 'CREATED'), '<a href="' . Route::url('index.php?option=' . $this->_option . "&controller=forum") . '">' . $section->get('title') . '</a>'),
                'details'     => array(
                    'title' => $section->get('title'),
                    'url'   => Route::url('index.php?option=com_psrsearch&controller=forum')
                )
            ],
            'recipients' => array(
                ['forum.site', 1],
                ['forum.section', $section->get('id')],
                ['user', $section->get('created_by')]
            )
        ]);

    }

    static function create_category($section_id, $alias, $title, $description)
    {
        $forum = new Manager('psrsearch', 0);

        $fields = array();
        $fields['id'] = '';
        $fields['state'] = 1;
        $fields['scope'] = $forum->get('scope');
        $fields['scope_id'] = $forum->get('scope_id');
        $fields['alias'] = 'plots';
        $fields['title'] = 'Candidates Discussion';
        $fields['section_id'] = $section_id;
        $fields['description'] = 'Discuss individual survey candidates';

        $fields = array_map('trim', $fields);

        // Instantiate a category
        $category = Category::oneOrNew($fields['id'])->set($fields);

        // Check for alias duplicates
        if (!$category->isUnique())
        {
            Notify::error(Lang::txt('COM_FORUM_ERROR_CATEGORY_ALREADY_EXISTS'));
        }

        // Store new content
        if (!$category->save())
        {
            Notify::error($category->getError());
        }

        // Log activity
        Event::trigger('system.logActivity', [
            'activity' => [
                'action'      => ($fields['id'] ? 'updated' : 'created'),
                'scope'       => 'forum.category',
                'scope_id'    => $category->get('id'),
                'description' => Lang::txt('COM_FORUM_ACTIVITY_CATEGORY_' . ($fields['id'] ? 'UPDATED' : 'CREATED'), '<a href="' . Route::url('index.php?option=' . $this->_option . "&controller=forum") . '">' . $category->get('title') . '</a>'),
                'details'     => array(
                    'title' => $category->get('title'),
                    'url'   => Route::url('index.php?option=' . $this->_option . "&controller=forum")
                )
            ],
            'recipients' => array(
                ['forum.site', 1],
                ['forum.section', $category->get('section_id')],
                ['user', $category->get('created_by')]
            )
        ]);
    }
}
