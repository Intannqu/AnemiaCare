"""Pemakaian: python database/data/prepare_dataset.py DATA_PENELITIAN_ASLI.xlsx database/data/dataset_anemia.csv
(butuh pandas, openpyxl). Tidak wajib dijalankan: CSV hasilnya sudah disertakan.

Bersihkan DATA_PENELITIAN_ASLI.xlsx -> dataset biner 9 atribut + label (sesuai Definisi Operasional skripsi)."""
import re, sys
import numpy as np, pandas as pd

SRC = sys.argv[1] if len(sys.argv) > 1 else 'DATA_PENELITIAN_ASLI.xlsx'
OUT = sys.argv[2] if len(sys.argv) > 2 else 'database/data/dataset_anemia.csv'

df = pd.read_excel(SRC)
df.columns = [c.strip() for c in df.columns]
raw_n = len(df)
df = df.dropna(subset=['Diagnoasa']).copy()          # baris kosong (hanya nomor urut)

def parse_bp(x):
    if not isinstance(x, str): return (np.nan, np.nan)
    m = re.match(r'^\s*(\d+)[/.](\d+)\s*$', x)       # '120.80' -> 120/80 (typo titik)
    return (float(m.group(1)), float(m.group(2))) if m else (np.nan, np.nan)

bp = df['tekanan darah'].apply(parse_bp)
sis = pd.Series([b[0] for b in bp], index=df.index)
dia = pd.Series([b[1] for b in bp], index=df.index)

out = pd.DataFrame(index=df.index)
out['no'] = df['No'].astype(int)
def parse_usia(v):
    if isinstance(v, str):
        m = re.match(r'^\s*(\d+)\s*bulan\s*$', v.lower())
        if m: return int(m.group(1)) / 12      # '3 bulan' -> 0.25 tahun
    return pd.to_numeric(v, errors='coerce')
usia = df['usia'].apply(parse_usia).astype(float)
out['usia_tahun'] = np.floor(usia)
out['usia'] = (usia >= 15).astype(int)                        # 0: <15, 1: >=15
out['jenis_kelamin'] = (df['jenis kelamin'].str.strip().str.lower() == 'laki-laki').astype(int)  # 1: laki-laki
for src, dst in [('kelmehan & kelelahan','kelemahan_kelelahan'),('jantung berdebar','jantung_berdebar'),
                 ('sesak nafas','sesak_napas'),('pucat','pucat'),('pusing','pusing'),
                 ('perubahan warna tinja','perubahan_warna_tinja')]:
    out[dst] = df[src].notna().astype(int)                    # tanda centang = gejala tercatat
out['hipotensi'] = ((sis < 90) | (dia < 60)).astype(int)      # <90/60 mmHg; TD tidak tercatat -> 0
out['tekanan_darah_tercatat'] = sis.notna().astype(int)
out['diagnosis_asli'] = df['Diagnoasa'].str.strip().str.lower()
out['label'] = out['diagnosis_asli'].str.startswith('anemia').astype(int)   # 1 = anemia

print('baris mentah:', raw_n, '| baris berisi data:', len(out))
assert out.usia_tahun.notna().all(), 'ada usia tak terbaca'
print('usia kosong/non-numerik:', out.usia_tahun.isna().sum(), out.loc[out.usia_tahun.isna(), 'no'].tolist())
out = out.drop(columns=['usia_tahun'])
print(out.label.value_counts().rename({1:'anemia',0:'non-anemia'}).to_dict())
print('TD tidak tercatat:', int((out.tekanan_darah_tercatat==0).sum()))
out.drop(columns=['tekanan_darah_tercatat']).to_csv(OUT, index=False)
print('ditulis ->', OUT)
