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