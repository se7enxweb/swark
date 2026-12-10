arsort
------

Summary
~~~~~~~
Sorts and returns the input array in reverse order, maintaining index associations.

Usage
~~~~~
::

    input|arsort( [flags] )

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

    {hash( 'a', 10, 'c', 2, 'd', 15, 'b', 8, 'e', 6 )|arsort}

Returns array( 'd' => 15, 'a' => 10, 'b' => 8, 'e' => 6, 'c' => 2 ).
