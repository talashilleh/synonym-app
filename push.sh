#!/bin/bash
read -p "Commit message: " msg
git add .
git commit -m "$msg"
git pull --rebase origin main
git push origin main
