<?php

/**
 * DeepL Translations Bundle for Contao Open Source CMS
 *
 * @license   LGPL-3.0-or-later
 * @copyright Copyright (c) 2026, numero2 - Agentur für digitales Marketing GbR
 */


namespace numero2\DeepLBundle\LanguageResolver;

use Contao\DataContainer;
use Contao\FaqBundle\ContaoFaqBundle;
use Contao\FaqCategoryModel;
use Contao\FaqModel;


class FaqResolver extends DefaultResolver implements TableAwareResolverInterface {


    public function supports( DataContainer $dc ): bool {

        return $this->supportsTable($dc->table);
    }


    public function supportsTable( string $table, ?string $parentTable=null ): bool {

        return class_exists(ContaoFaqBundle::class)
            && in_array($table, [FaqModel::getTable(), FaqCategoryModel::getTable()], true);
    }


    protected function resolvePageId( DataContainer $dc ): ?int {

        $categoryId = $dc->id;

        if( $dc->table === FaqModel::getTable() ) {

            $faq = FaqModel::findById($dc->id);

            if( !$faq ) {
                return null;
            }

            $categoryId = $faq->pid;
        }

        $category = FaqCategoryModel::findById($categoryId);

        return $category ? (int) $category->jumpTo : null;
    }
}
