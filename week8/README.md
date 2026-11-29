Week 8 Lesson 1 - Task 3:  Attack Your Own Form Challenge:

1. Submit "><script>alert(1)</script> as the name. With escaping off, then on. Describe the difference.

Off: localhost says 1 and it's name become "">"
On: All the student named ""><script>alert(1)</script> changed into ""><script>alert(1)</script>" name when I turned it on

2. In DevTools, delete the required attribute and submit empty. Does your PHP still reject it? It must.

PHP rejected the empty submission and displayed all validation errors.
Server-side validation works even without browser-side required attributes.

3. Change <input type="number"> to type="text" in DevTools and submit abc as the score. Does PHP catch it?

PHP rejected abc as the score.
is_numeric() performs server-side validation even when
the browser input type is changed.

Week 8 Lesson 2 - Task 1: Generate and Verify a Hash Core:

1. Write make-hash.php that echoes password_hash("student123", PASSWORD_DEFAULT). Reload it three times and note in a comment that the output differs every time, and why. Copy one hash into a $users array in login.php.

If the same password always produced the same hash, their stored hashes would also be identical.

An attacker who steals the database could identify accounts sharing passwords more easily and use precomputed password-hash lookup tables.

Task 3: Prove the Protection is Real Challenge:

1. Remove the exit; from auth.php, then run curl -i http://localhost/week8/dashboard.php while logged out. Does the protected HTML come back? Put the exit back and run it again.

Without exit;:

When I removed exit; from auth.php and ran the curl command, the response still showed the redirect to login.php, but the dashboard HTML also appeared in the 

With exit; restored:

After putting exit; back and running curl again, it still returned a 302 redirect, but this time the dashboard HTML did not appear. The response had Content-Length: 0.

2. In DevTools → Application, note the PHPSESSID value before and after logging in. Did it change, and why should it?

Before login: 5e3881ce0211b9f8fa7fd9588e062e72

After login: a31dfbd154c125c0cf6df030cd4338f4

The PHPSESSID value changed after I logged in successfully. The session ID before login was different from the one after login.

3. Delete the PHPSESSID cookie while on the dashboard and reload. What happens, and which line caused it?

I deleted the PHPSESSID cookie while I was on the dashboard. After reloading the page, it redirected me back to login.php. A new PHPSESSID value was created: 7c4bddf78673887f084334088f1ceccc.

PHPSESSID removes the browser's connection to my logged-in session. The isset($_SESSION["user_id"]) check in auth.php detects that I'm no longer logged in and redirects me to login.php.