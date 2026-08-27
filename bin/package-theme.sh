#!/usr/bin/env bash
set -euo pipefail

project_root="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
theme_relative_path="themes/kerex-ecotec"
theme_directory="$project_root/$theme_relative_path"
distribution_directory="$project_root/dist"
archive="$distribution_directory/kerex-ecotec.zip"
archive_tmp="$distribution_directory/.kerex-ecotec.zip.tmp"

if [[ ! -f "$theme_directory/style.css" || ! -f "$theme_directory/functions.php" ]]; then
	echo "Expected a WordPress theme at $theme_directory." >&2
	exit 1
fi

mkdir -p "$distribution_directory"
rm -f "$archive_tmp"

mapfile -t package_files < <(
	cd "$project_root"
	cd themes
	find "$(basename "$theme_relative_path")" -type f \
		! -name '.DS_Store' \
		! -name 'Thumbs.db' \
		! -path '*/.git/*' \
		! -path '*/.github/*' \
		! -path '*/.idea/*' \
		! -path '*/.vscode/*' \
		! -path '*/node_modules/*' \
		! -path '*/test/*' \
		! -path '*/tests/*' \
		-print | LC_ALL=C sort
)

if (( ${#package_files[@]} == 0 )); then
	echo 'No theme files found to package.' >&2
	exit 1
fi

(
	cd "$project_root/themes"
	zip -X -q "$archive_tmp" "${package_files[@]}"
)
mv -f "$archive_tmp" "$archive"
printf 'Created %s\n' "${archive#$project_root/}"
