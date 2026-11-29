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

Week 8 Lesson 1 - Task 1: Generate and Verify a Hash Core:

1. Write make-hash.php that echoes password_hash("student123", PASSWORD_DEFAULT). Reload it three times and note in a comment that the output differs every time, and why. Copy one hash into a $users array in login.php.

If the same password always produced the same hash, their stored hashes would also be identical.

An attacker who steals the database could identify accounts sharing passwords more easily and use precomputed password-hash lookup tables.

