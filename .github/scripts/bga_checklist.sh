#!/usr/bin/env bash
# BGA Studio upload checklist script
# Fails if any required file or directory is missing

set -e

# Detect game name from main PHP file in backend/modules
GAME_MODULE=$(ls backend/modules/*.game.php 2>/dev/null | head -n1)
if [ -z "$GAME_MODULE" ]; then
  echo "❌ ERROR: No main game PHP file found in backend/modules/*.game.php"
  exit 1
fi
GAME_NAME=$(basename "$GAME_MODULE" .game.php)

# Checklist
REQUIRED=(
  "$GAME_MODULE"
  "frontend/js"
  "frontend/css"
  "img"
  "backend/modules/${GAME_NAME}.action.php"
  "backend/modules/${GAME_NAME}.view.php"
  "backend/modules/${GAME_NAME}_${GAME_NAME}.tpl"
  "backend/modules/gameinfos.inc.php"
  "backend/modules/material.inc.php"
  "backend/modules/states.inc.php"
  "backend/modules/dbmodel.sql"
)

MISSING=()
for path in "${REQUIRED[@]}"; do
  if [ ! -e "$path" ]; then
    MISSING+=("$path")
  fi
done

if [ ${#MISSING[@]} -ne 0 ]; then
  echo "❌ ERROR: The following required files or directories are missing:"
  for f in "${MISSING[@]}"; do
    echo "  - $f"
  done
  exit 1
fi

echo "✅ All required BGA Studio files are present."
