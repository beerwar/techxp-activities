Error 1: Access to fetch at 'file:///...' from origin 'null' has been blocked by CORS policy.
Explanation: fetch cannot access local project files through file://.

Error 2: SyntaxError: Expected property name or '}' in JSON at position 9 (line 2 column 7).
Explanation: JSON object keys must be enclosed in double quotes.

Error 3: Promise {<pending>}
TypeError: rows.forEach is not a function
Explanation: response.json() returns a Promise, so await is needed to get the parsed array.