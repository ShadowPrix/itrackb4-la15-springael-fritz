# ITRACKB4 LA15 - Movies

Prepared by: Fritz C. Springael

## Q1:
Your project answered one question last week and a second one this week. Name both questions, say which one your policy answers, and point at the file that answers the other.

[Answer - Last week's question was "who are you?" (authentication) and this week's is "what may you do?" (authorisation). My MoviePolicy answers the second one, in app/Policies/MoviePolicy.php. The first one is answered by LoginController and RegisterController, and by the auth middleware on the create, store, edit, update and destroy routes in routes/web.php.]

## Q2:
role is not in your User model's $fillable, and yet you set it and saved it in Tinker. Explain why both of those are true, and say what $fillable is actually guarding you against.

[Answer - $fillable only filters mass assignment, which is when I hand an array to create(), fill() or update(). In Tinker I set the property myself with $u->role = 'admin' and then called save(), so that is not mass assignment and nothing filters it. $fillable is there to stop request data from sneaking in a field like role. In my RegisterController, User::create($validated) only receives name, email and password, and $fillable is the second filter behind that.]

## Q3:
A signed-in non-admin typing your create address gets a 403. A guest typing the same address gets your login page. Say which layer produced each response, and why the two are deliberately different.

[Answer - The guest gets the login page because the auth middleware on the movies.create route stops the request before MovieController runs, so the policy is never asked. The signed-in non-admin passes the middleware, then Gate::authorize('create', Movie::class) in create() fails against MoviePolicy and Laravel turns that into a 403. They are different because a guest has not been identified yet, so logging in is the useful answer, while the non-admin is already known and logging in again would not change the result.]

## Q4:
Your list and detail pages are still open to everybody, and your policy says so. Explain why that is a decision and not something you forgot.

[Answer - My movie list is a catalogue, so anyone should be able to browse it. That is why viewAny() and view() in MoviePolicy return true, and why index() and show() in MovieController have no Gate::authorize call and no auth middleware. It is written down in the policy on purpose, so the file matches what my project actually does.]

## Q5:
The same rule is read by your controller and by your list page. What would go wrong if you had written that role check in both places by hand instead of in a policy?

[Answer - If I wrote $user->role === 'admin' in MovieController and again in movies/index.blade.php, then changing the rule later means finding every copy, and one missed copy makes the page and the server disagree. I could end up with an Add button that leads to a 403, or a hidden button on a URL that still works. With MoviePolicy, Gate::authorize and @can both read the same create, update and delete methods. I saw this in screenshot 21, where making create() return false removed my Add button and gave me a 403 at /movies/create at the same time.]

## Q6:
What does SESSION_LIFETIME count, what does it not count, and why was there no warning before you found yourself logged out?

[Answer - SESSION_LIFETIME counts the minutes a session can sit idle since my last request. It does not count how long ago I logged in, and any request I make resets it. There was no warning because the server only checks the session when the next request arrives, and it has no way to push a message to my open browser. In screenshot 20 I set it to 1, waited, clicked Add New Movie, and landed on /login.]