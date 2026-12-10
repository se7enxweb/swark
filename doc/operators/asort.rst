asort
-----

Summary
~~~~~~~
Sorts and returns the input array, maintaining index associations.

Usage
~~~~~
::

    input|asort( [flags] )

Parameters
~~~~~~~~~~
=========  ======================================================================  ========
Name       Description                                                             Required
=========  ======================================================================  ========
flags      PHP's sort flags: a number, or a name such as SORT_NUMERIC, SORT_STRING  No
           or SORT_NATURAL. Empty: SORT_REGULAR.
=========  ======================================================================  ========

Examples
~~~~~~~~
::

    {hash( 'a', 10, 'c', 2, 'd', 15, 'b', 8, 'e', 6 )|asort}

Returns array( 'c' => 2, 'e' => 6, 'b' => 8, 'a' => 10, 'd' => 15 ).
