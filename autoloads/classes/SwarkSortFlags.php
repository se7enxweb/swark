<?php
//
// Swark - extension for Exponential
// Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.
//
// This program is free software; you can redistribute it and/or
// modify it under the terms of version 2.0 of the GNU General
// Public License as published by the Free Software Foundation.
//
// This program is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
// GNU General Public License for more details.
//

/**
 * The optional flags parameter of the sort, asort and arsort operators: a number (PHP's sort flags) or the name of
 * one of PHP's sort constants, such as SORT_NUMERIC, SORT_STRING or SORT_NATURAL. Empty or unknown: SORT_REGULAR.
 */
class SwarkSortFlags
{
    static function value( $flags )
    {
        if ( is_int( $flags ) || ( is_string( $flags ) && ctype_digit( $flags ) ) )
        {
            return (int)$flags;
        }
        if ( is_string( $flags ) && preg_match( '/^SORT_[A-Z_]+$/', $flags ) && defined( $flags ) )
        {
            return (int)constant( $flags );
        }
        return SORT_REGULAR;
    }
}

?>