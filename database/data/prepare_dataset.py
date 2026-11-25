import sys
import pandas as pd

SRC = sys.argv[1] if len(sys.argv) > 1 else 'BISMILAH_FIXS_DATA_MINING.xlsx'
OUT = sys.argv[2] if len(sys.argv) > 2 else 'database/data/dataset_anemia.csv'
SHEET = 'DATA TRANSFORMATION (2)'

df = pd.read_excel(SRC, sheet_name=SHEET)
df = df.loc[:, ~df.columns.astype(str).str.startswith('Unnamed')]   # buang kolom kosong di kanan
df.columns = [str(c).strip() for c in df.columns]
df = df.dropna(subset=['Diagnoasa']).copy()                          # buang baris kosong (jika ada)

YA_TIDAK = {'ya': 1, 'tidak': 0}


def ya_tidak(column: str) -> pd.Series:
    mapped = df[column].astype(str).str.strip().str.lower().map(YA_TIDAK)
    assert mapped.notna().all(), f"kolom '{column}' berisi nilai selain Ya/Tidak"
    return mapped.astype(int)


out = pd.DataFrame(index=df.index)
out['no'] = df['No'].astype(int)

usia = df['usia'].astype(str).str.strip()
assert usia.isin(['≥15', '<15']).all(), "kolom 'usia' harus berisi '≥15' atau '<15'"
out['usia'] = (usia == '≥15').astype(int)                            # 0: <15, 1: >=15

jenis_kelamin = df['jenis kelamin'].astype(str).str.strip().str.lower()
assert jenis_kelamin.isin(['laki-laki', 'perempuan']).all(), "kolom 'jenis kelamin' tidak dikenali"
out['jenis_kelamin'] = (jenis_kelamin == 'laki-laki').astype(int)    # 1: laki-laki

for src, dst in [('kelmehan & kelelahan', 'kelemahan_kelelahan'), ('jantung berdebar', 'jantung_berdebar'),
                 ('sesak nafas', 'sesak_napas'), ('pucat', 'pucat'), ('pusing', 'pusing'),
                 ('perubahan warna tinja', 'perubahan_warna_tinja'), ('Hipotensi', 'hipotensi')]:
    out[dst] = ya_tidak(src)

diagnosis = df['Diagnoasa'].astype(str).str.strip().str.lower()
assert diagnosis.isin(['anemia', 'non anemia']).all(), "kolom 'Diagnoasa' harus 'Anemia' atau 'Non Anemia'"
out['diagnosis_asli'] = diagnosis
out['label'] = (diagnosis == 'anemia').astype(int)                   # 1 = anemia

assert out['no'].is_unique, "kolom 'No' ada yang dobel"
print('baris data:', len(out))
print(out.label.value_counts().rename({1: 'anemia', 0: 'non-anemia'}).to_dict())
out.to_csv(OUT, index=False)
print('ditulis ->', OUT)

