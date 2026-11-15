"""Запуск проверок документации и чистой установки."""
from pathlib import Path
import subprocess,sys,os
ROOT=Path(__file__).resolve().parents[1]
subprocess.run([sys.executable,str(ROOT/'tests/documentation.py')],check=True)
if os.name!='nt':
    subprocess.run([sys.executable,str(ROOT/'tests/installer.py')],check=True)
    subprocess.run([sys.executable,str(ROOT/'tests/installer.py'),'--training'],check=True)
else:print('Изолированная проверка Linux-установщика выполняется в GitHub Actions.')
