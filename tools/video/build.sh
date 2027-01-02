#!/bin/sh
# Сборка ролика: ./build.sh <имя_сценария> <секунд>   (30 кадров/с; результат — <имя>.mp4 и <имя>-poster.jpg рядом)
set -e
cd "$(dirname "$0")"; V=$1; N=$(( $2 * 30 ))
rm -rf /tmp/botpro_frames/$V
python3 cap.py "$V" "$N"
ffmpeg -y -loglevel error -framerate 30 -i /tmp/botpro_frames/$V/%04d.jpg -c:v libx264 -crf 26 -preset veryfast -pix_fmt yuv420p -movflags +faststart -an "$V.mp4"
cp /tmp/botpro_frames/$V/$(printf %04d $(( N * 2 / 3 ))).jpg "$V-poster.jpg"
