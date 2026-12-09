# IPT2 Week 2 Take-Home Lab
## Library Catalog in JSON

*Name:* John calrk M. joven
*Section:* BSIT-3A
*Subject:* Integrative Programming and Technologies 2
*School:* St. Louis College of Bulanao

---

## Part 1: JSON Errors

| Line | Error | Fix |
|---|---|---|
| 3 | Single quotes | Changed to double quotes |
| 9 | True is invalid | Changed to true |
| 10 | Leading zero | Changed 03 to 3 |
| 11 | Trailing comma in array | Removed extra comma |
| 11 | Trailing comma after array | Removed extra comma |
| 14 | Unquoted key | Added double quotes |
| 16 | Invalid comment | Removed comment |
| 18 | Missing comma | Added comma after 2 |

## Part 2: Books JSON

Created a library catalog containing 8 books.
Each book has an ISBN, title, author, year,
copies, availability, subtitle, genres, and shelf.

## Part 3: Catalog PHP

Created an HTML table displaying all books.
The page also displays the total copies and
number of available books.

## Part 4: Books API

Created a JSON API with genre and availability
filters using PHP query strings.

## Part 5: Books Database

Created a MySQL database named ipt2 with
a books table containing 5 or more records.
The PHP file converts database records into JSON.

## Reflection Questions

### 1. Why does books-api.php send a Content-Type: application/json header, but catalog.php does not?

The books-api.php sends this header because its output is JSON data. Meanwhile, catalog.php displays an HTML page, so it does not need the JSON content type.

### 2. In Part 5, why did you have to convert "1" to true and "Poetry,Classic" to an array before sending the JSON?

I converted them because MySQL returns database values in a different format. JSON needs the correct data types, so I converted the values to boolean and array.

### 3. What would happen to another program reading your API if you forgot array_values() after filtering?

The filtered books might be returned as a JSON object instead of an array because their original numeric keys are preserved. This could cause problems for another program expecting a JSON array.

## Screenshots

1. ![Fixed JSON](screenshot/Screenshot (48).png)
2. ![books json](<screenshot/Screenshot (50).png>)
3. ![json validator](<screenshot/Screenshot (51).png>)
4. ![json validator](<screenshot/Screenshot (52).png>)
5. ![git working](<screenshot/Screenshot (53).png>)
6. ![git working](<screenshot/Screenshot (54).png>)
7. ![pretty-print](<screenshot/Screenshot (55).png>)
8. ![git working](<screenshot/Screenshot (56).png>)
9. ![git error work](<screenshot/Screenshot (57).png>)
10. ![git/xampp](<screenshot/Screenshot (58).png>)
## Conclusion

This activity helped me understand how JSON,
PHP, and MySQL work together. I learned how to
create JSON files, display data using PHP,
filter records, and retrieve database records
as JSON.