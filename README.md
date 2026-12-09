# IPT2 Week 2 Take-Home Lab: SLCB Library Catalog

**Name:** Shanley Col-ao  
**Section:** BSIT 3A  
**Folder:** `ipt2-library-Col-ao`

## Required files
`fixed.json`, `books.json`, `catalog.php`, `books-api.php`, `books-db.php`, `books.sql`, and `README.md`.

## Part 1 — JSON error table

| Line | Error | Fix |
|---|---|---|
| 3 | Key uses single quotes | Use `"location"` |
| 9 | `True` is not a JSON boolean | Use `true` |
| 10 | Number has a leading zero (`03`) | Use `3` |
| 11 | Trailing comma inside genres array | Remove comma after `"Classic"` |
| 11 | Extra comma after the genres property | Remove comma after `]` |
| 14 | `isbn` key is not quoted | Use `"isbn"` |
| 16 | JSON does not allow comments | Remove `// sequel of Noli` |
| 18 | Missing comma after copies value | Add comma after `2` |

The corrected JSON is in `fixed.json`. Validate it at https://jsonlint.com/ and paste a screenshot below.

## Part 2 — books.json
The file contains 8 books, correct data types, nested shelf objects, genre arrays, and null subtitles. At least two books are unavailable. Validate it at JSONLint and paste a screenshot below.

## Part 3 — catalog.php
Open `http://localhost/ipt2-library-Col-ao/catalog.php`. Add screenshots of the working table and the invalid-JSON error test. Restore `books.json` after testing.

## Part 4 — books-api.php
Test these four requests in Postman and paste screenshots showing status code and Content-Type:
1. `http://localhost/ipt2-library-Col-ao/books-api.php`
2. `http://localhost/ipt2-library-Col-ao/books-api.php?genre=Poetry`
3. `http://localhost/ipt2-library-Col-ao/books-api.php?available=true`
4. `http://localhost/ipt2-library-Col-ao/books-api.php?genre=Classic&available=true`

## Part 5 — MySQL
Start Apache and MySQL in XAMPP. Import `books.sql` in phpMyAdmin; it creates database `ipt2`, table `books`, and 8 records. Open `http://localhost/ipt2-library-Col-ao/books-db.php`. Screenshot the JSON response. Then stop MySQL and request the same URL again; screenshot the HTTP 500 error. Restart MySQL afterwards.

## Reflection questions

**1. Why does books-api.php send a Content-Type: application/json header, but catalog.php does not?**  
`books-api.php` sends JSON data, so the header tells the browser or other programs how to interpret the response. `catalog.php` displays an HTML webpage, so it returns HTML instead.

**2. In Part 5, why convert "1" to true and "Poetry,Classic" to an array before sending JSON?**  
Database values from these columns are returned as strings. Converting them gives the JSON correct data types: a boolean for availability and an array for genres.

**3. What happens if array_values() is forgotten after filtering?**  
PHP may encode the filtered results as a JSON object with numbered keys instead of a JSON array. A program expecting a list may not read the response as intended.

## Submission checklist
- [ ] Validate both JSON files with JSONLint.
- [ ] Add all required screenshots in this README.
- [ ] Check all 7 required files are present.
- [ ] Push the folder to GitHub and submit the repository link in the LMS.
