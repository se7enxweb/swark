sort
----

Summary
~~~~~~~
Sorts and returns the input array.

Usage
~~~~~
::

    input|sort( [flags] )

Note that this operator assigns new keys to the output array.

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

    {hash( 'a', 10, 'c', 2, 'd', 15, 'b', 8, 'e', 6 )|sort}

Returns array( 2, 6, 8, 10, 15 ).
