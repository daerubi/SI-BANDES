<?php
echo 'Current User: ' . get_current_user() . "\n";
echo 'CWD: ' . getcwd() . "\n";
echo 'Git Version: ' . shell_exec('git --version 2>&1') . "\n";
echo 'Git Status: ' . shell_exec('git status 2>&1') . "\n";
