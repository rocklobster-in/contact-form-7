# Vocabulary

## Version

2026-09-20

## Rules

### all

An `all` rule verifies that all child rules in the `rules` property that match the current context pass validation. Child rules are evaluated in order from the top; if any rule fails, the iteration terminates at that point.

### any

An `any` rule verifies that at least one child rule in the `rules` property that matches the current context passes validation. Child rules are evaluated in order from the top; if any rule passes, the iteration terminates at that point.

### date

A `date` rule verifies that the field specified by the `field` property is empty or contains a date value in the YYYY-MM-DD format.

### dayofweek

A `dayofweek` rule verifies that the field specified by the `field` property is empty or contains a date value that is on the day of the week specified by the `accept` property. The `accept` property accepts an array of ISO 8601 integer values representing the days of the week (1 through 7, with 1 being Monday and 7 being Sunday).

### email

An `email` rule verifies that the field specified by the `field` property is empty or contains a valid email address.

### enum

An `enum` rule verifies that the field specified by the `field` property is empty or contains a string value that matches one of the values specified by the `accept` property.

### file

A `file` rule verifies that the field specified by the `field` property is empty or contains a file object value, and its file type matches one of the file types specified by the `accept` property.

### maxdate

A `maxdate` rule verifies that the field specified by the `field` property is empty or contains a date value that is not later than the date specified by the `threshold` property.

### maxfilesize

A `maxfilesize` rule verifies that the field specified by the `field` property is empty or contains a file object value, and if it's filled, the file size (in bytes) is not larger than the size specified by the `threshold` property.

### maxitems

A `maxitems` rule verifies that the number of selected fields (specified by the `field` property) is zero or a number not larger than the number specified by the `threshold` property.

### maxlength

A `maxlength` rule counts the characters (as UTF-16 code units) in the fields specified by the `field` property. It verifies that the total number of characters is zero or a number not larger than the number specified by the `threshold` property.

### maxnumber

A `maxnumber` rule verifies that the field specified by the `field` property is empty or contains a numerical value that is not greater than the number specified by the `threshold` property.

### mindate

A `mindate` rule verifies that the field specified by the `field` property is empty or contains a date value that is not earlier than the date specified by the `threshold` property.

### minfilesize

A `minfilesize` rule verifies that the field specified by the `field` property is empty or contains a file object value, and if it's filled, the file size (in bytes) is not smaller than the size specified by the `threshold` property.

### minitems

A `minitems` rule verifies that the number of selected fields (specified by the `field` property) is zero or a number not smaller than the number specified by the `threshold` property.

### minlength

A `minlength` rule counts the characters (as UTF-16 code units) in the fields specified by the `field` property. It verifies that the total number of characters is zero or a number not smaller than the number specified by the `threshold` property.

### minnumber

A `minnumber` rule verifies that the field specified by the `field` property is empty or contains a numerical value that is not lower than the number specified by the `threshold` property.

### number

A `number` rule verifies that the field specified by the `field` property is empty or contains a string value that represents a floating-point number.

### required

A `required` rule verifies that the field specified by the `field` property has a string value.

### requiredfile

A `requiredfile` rule verifies that the field specified by the `field` property has a file object value.

### stepnumber

A `stepnumber` rule verifies that the field specified by the `field` property is empty or contains a numerical value that matches one of the allowed values calculated based on the `base` and `interval` properties. Specifically, when the field value equals the base value plus an integral multiple of the interval value, the rule is validated. Both the `base` and `interval` properties must have integer or floating-point values.

### tel

A `tel` rule verifies that the field specified by the `field` property is empty or contains a telephone number.

### time

A `time` rule verifies that the field specified by the `field` property is empty or contains a time value in the hh:mm or hh:mm:ss format.

### url

A `url` rule verifies that the field specified by the `field` property is empty or contains a valid URL (only 'http' and 'https' protocols are acceptable).
