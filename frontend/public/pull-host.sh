#!/bin/bash
set -e
cd /home/u851288535/domains/artist.abanoubsamir.com/public_html
git fetch --depth 1 origin host
git checkout -f -B host origin/host
rm -f chk-git-8f3a.php
git rev-parse --short HEAD
