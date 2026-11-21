# ITRACKB4 LA14 - Movies

Prepared by: Fritz C. Springael

## Q1:
Authentication and authorisation are not the same. In one sentence each: what did this lesson give you, and what is still missing next meeting?

[Answer - authentication = who you are (register/login/logout today), authorisation = what you may do (next meeting, because right now any account can edit or delete every movie).]


## Q2:
Why does a successful login call session()->regenerate()? What goes wrong if you skip it?

[Answer - After a successful login, my LoginController calls session()->regenerate() so Laravel throws away the old session id and issues a new one. This closes session fixation: if someone had planted a known id in the browser before login, they could otherwise hold my signed in session. If I skipped it, the old id would stay valid after login.]

## Q3:
Why does a failed login use the same message for a wrong password and an unknown email?

[Answer - A message like "no such email" tells a stranger which emails are registered in your movie app, one guess at a time. A message like "no such email" tells a stranger which emails are registered in your movie app, one guess at a time.]

## Q4:
Why do index and show stay public while create/edit/update/destroy use auth?

[Answer - the movie list is a catalogue, so index and show stay open, the five that change data go behind auth.]

## Q5:
You hid Add (and actions) for guests. Why is that not enough to secure those actions? What actually stops a stranger?

[Answer - hiding Add is tidiness, the URL still exists, and only the auth middleware actually blocks it (that's what screenshot 19 showed).]

## Q6:
In screenshot 20 the route name was wrong. Why does auth middleware care that the route is named exactly login?

[Answer - auth redirects to the route named login, a different name gives "Route [login] not defined" (your screenshot 20).]