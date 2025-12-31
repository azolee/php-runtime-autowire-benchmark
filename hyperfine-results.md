hyperfine -w 5 -m 50 \
  'CASE=simple MODE=direct php -d opcache.enable_cli=1 bin/cold.php' \
  'CASE=simple MODE=naive  php -d opcache.enable_cli=1 bin/cold.php' \
  'CASE=simple MODE=cached php -d opcache.enable_cli=1 bin/cold.php'

Results:

Summary:
  CASE=simple MODE=direct php -d opcache.enable_cli=1 bin/cold.php ran
    1.03 ± 0.05 times faster than CASE=simple MODE=cached php -d opcache.enable_cli=1 bin/cold.php
    1.04 ± 0.06 times faster than CASE=simple MODE=naive  php -d opcache.enable_cli=1 bin/cold.php

Summary
  CASE=zero MODE=direct php -d opcache.enable_cli=1 bin/cold.php ran
    1.01 ± 0.07 times faster than CASE=zero MODE=cached php -d opcache.enable_cli=1 bin/cold.php
    1.02 ± 0.05 times faster than CASE=zero MODE=naive  php -d opcache.enable_cli=1 bin/cold.php

Summary
  CASE=defaults MODE=cached php -d opcache.enable_cli=1 bin/cold.php ran
    1.01 ± 0.06 times faster than CASE=defaults MODE=direct php -d opcache.enable_cli=1 bin/cold.php
    1.12 ± 0.35 times faster than CASE=defaults MODE=naive  php -d opcache.enable_cli=1 bin/cold.php

Summary
  CASE=resolver MODE=naive  php -d opcache.enable_cli=1 bin/cold.php ran
    1.01 ± 0.08 times faster than CASE=resolver MODE=direct php -d opcache.enable_cli=1 bin/cold.php
    1.01 ± 0.08 times faster than CASE=resolver MODE=cached php -d opcache.enable_cli=1 bin/cold.php

Summary
  CASE=complex MODE=direct php -d opcache.enable_cli=1 bin/cold.php ran
    1.03 ± 0.05 times faster than CASE=complex MODE=naive  php -d opcache.enable_cli=1 bin/cold.php
    1.03 ± 0.05 times faster than CASE=complex MODE=cached php -d opcache.enable_cli=1 bin/cold.php