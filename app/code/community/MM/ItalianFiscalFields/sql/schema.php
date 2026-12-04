<?php

/**
 * SPDX-FileCopyrightText: 2026 Tony MageMEGA <https://magemega.com>
 * SPDX-License-Identifier: OSL-3.0
 * @package MM_ItalianFiscalFields
 */

declare(strict_types=1);

use Doctrine\DBAL\Schema\SchemaEditor;
use Doctrine\DBAL\Schema\TableEditor;
use Doctrine\DBAL\Types\Types;
use Maho\Db\Schema;

return static function (SchemaEditor $schema): void {
    $addFiscalFields = static function (TableEditor $table): void {
        $table
            ->addColumn(Schema::column('cod_fisc', Types::STRING, length: 255, notNull: false, comment: 'Codice Fiscale'))
            ->addColumn(Schema::column('email_pec', Types::STRING, length: 255, notNull: false, comment: 'Email PEC'))
            ->addColumn(Schema::column('cod_sdi', Types::STRING, length: 255, notNull: false, comment: 'Codice SdI'));
    };

    $schema->modifyTableByUnquotedName('sales_flat_quote_address', $addFiscalFields);
    $schema->modifyTableByUnquotedName('sales_flat_order_address', $addFiscalFields);
};
