#!/bin/bash
cd /home/hazem/dev/seawear
for f in storage/app/private/products/*; do
    if [ -f "$f" ]; then
        cp "$f" storage/app/public/products/
        echo "Copied: $(basename $f)"
    fi
done
echo "All files copied!"
