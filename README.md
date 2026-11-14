# ITRACKB4 LA13 - Movies

Prepared by: Fritz C. Springael

## Q1:
Your HomeController is not a resource controller. Name two things an index() on a resource controller does that yours does not have to.

[Answer - A resource controller's index() loads a list of rows from the database
through its model (for me, Movie::with('genre')), and it reads values from
the address bar, such as search, genre_id, is_available, sort and page, to
filter, sort and paginate that list. My HomeController needs neither. It
only returns the home view with two counts, so it has no list to build and
no query string to read.]


## Q2:
Your pagination links lost the search term until you added one method. Say what those links contained before, and what the controller therefore received.

[Answer - Before I added withQueryString(), my page links contained only the page
number (the address was just /movies?page=2). The controller therefore
received no search value, ran the query unfiltered, and showed all 21
movies with an empty search box. withQueryString() adds every value already
in the address to each page link, so page 2 keeps search, genre, availability
and sort.]

## Q3:
A misspelled sort value does not break your page. Explain why that is worse than an error, and what your allowed list does about it.

[Answer - A bad value like ?sort=titel does not cause an error on SQLite. The page
loads normally but the list comes back in no particular order, so nobody
notices that the sort failed. That silent failure is worse than an error,
and on another database the same URL could break the page. My allowed list
(title, rating, year) checks the value first, and anything else falls back
to title.]