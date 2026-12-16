"""Análisis de Probabilidad y Estadística sobre los datos de cd_trapiche.sql.

Reproduce todos los números del póster (poster_probabilidad_estadistica.pdf).
Requiere: pip install numpy scipy
Uso: python analisis_estadistico.py
"""
import math
import statistics as st
from datetime import date

import numpy as np
from scipy import stats

# Datos tomados de cd_trapiche.sql (tablas ventas, donaciones, jugadores, pago_sueldos)
ventas = [4400, 18000, 5000, 5000, 3600, 19200]
donaciones = [5000, 10000, 3000, 20000, 15000, 8000]
sueldos = [350000, 350000, 300000, 460000, 460000, 500000]

# Jugadores sin el registro de prueba (altura 1,00 m y fecha 0000-00-00 = dato atípico)
altura = [1.86, 1.80, 1.75, 1.72, 1.78]
peso = [82.5, 76.0, 70.2, 68.4, 74.0]
nacimiento = [date(2001, 4, 12), date(2002, 9, 3), date(2003, 1, 27),
              date(2004, 6, 18), date(2005, 11, 30)]


def descriptiva(nombre, datos):
    x = np.array(datos, dtype=float)
    media, s = x.mean(), x.std(ddof=1)
    t = stats.t.ppf(0.975, len(x) - 1)
    margen = t * s / math.sqrt(len(x))
    print(f"\n{nombre} (n = {len(x)})")
    print(f"  media {media:,.1f} | mediana {np.median(x):,.1f} | moda {st.multimode(datos)}")
    print(f"  desv. s {s:,.1f} | CV {100 * s / media:.1f}% | rango {x.min():,.0f} a {x.max():,.0f}")
    print(f"  IC 95% de la media: [{media - margen:,.0f} ; {media + margen:,.0f}]")


print("=== 1. ESTADÍSTICA DESCRIPTIVA ===")
descriptiva("Total por venta", ventas)
descriptiva("Donaciones", donaciones)
descriptiva("Sueldos", sueldos)
descriptiva("Altura (m)", altura)
descriptiva("Peso (kg)", peso)

hoy = date(2026, 12, 16)
edades = [int((hoy - n).days // 365.25) for n in nacimiento]
imc = [p / h ** 2 for h, p in zip(altura, peso)]
print(f"\nEdades {edades} -> media {np.mean(edades):.1f} | IMC medio {np.mean(imc):.1f}")
print(f"Altura media con el dato atípico: {np.mean(altura + [1.00]):.2f} m")

print("\n=== 2. CORRELACIÓN Y REGRESIÓN ===")
r, p = stats.pearsonr(altura, peso)
reg = stats.linregress(altura, peso)
print(f"r = {r:.3f} (R² = {r * r:.2f}, p = {p:.4f})")
print(f"peso ≈ {reg.intercept:.1f} + {reg.slope:.1f} · altura")

print("\n=== 3. FRECUENCIAS Y PROBABILIDAD ===")
unidades = {"Bebida": 6, "Sopaipilla": 4, "Completo": 3, "Camiseta": 2, "Café": 2, "Agua": 1}
total = sum(unidades.values())
for producto, n in unidades.items():
    print(f"  {producto:<11} {n} -> {n / total:.0%}")
print(f"P(A) venta > $10.000 = 2/6 = {2 / 6:.2f}; P(A | camiseta) = 1 -> dependientes")

print("\n=== 4. DISTRIBUCIONES ===")
print(f"Binomial n=3, p=0,5: P(X >= 2) = {stats.binom.sf(1, 3, 0.5):.2f}")
lam = 6 / 4
print(f"Poisson λ = {lam}: P(0) = {stats.poisson.pmf(0, lam):.2f}, P(>= 1) = {1 - stats.poisson.pmf(0, lam):.2f}")

print("\n=== 5. PRUEBA DE HIPÓTESIS ===")
carolina, jorge = [4400, 18000, 3600], [5000, 5000, 19200]
res = stats.ttest_ind(carolina, jorge, equal_var=False)
print(f"Carolina {np.mean(carolina):,.0f} vs Jorge {np.mean(jorge):,.0f}: t = {res.statistic:.2f}, p = {res.pvalue:.2f}")
print("p > 0,05 -> no se rechaza H0" if res.pvalue > 0.05 else "p <= 0,05 -> se rechaza H0")
