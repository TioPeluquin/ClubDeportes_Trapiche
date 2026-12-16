# Probabilidad y Estadística aplicada a cd_trapiche

Material de apoyo para explicar cómo el sistema del Club Deportivo Trapiche se relaciona con el ramo de Probabilidad y Estadística.

| Archivo | Qué es |
|---|---|
| `poster_probabilidad_estadistica.pdf` | Póster guía para imprimir o mostrar en pantalla |
| `poster_probabilidad_estadistica.png` | El mismo póster como imagen |
| `poster_probabilidad_estadistica.html` | Versión web del póster (se abre en el navegador) |
| `analisis_estadistico.py` | Script que calcula todos los números del póster a partir de `cd_trapiche.sql` |

## Cómo reproducir los cálculos

```bash
pip install numpy scipy
python docs/estadistica/analisis_estadistico.py
```

## Temas que cubre

1. Población, muestra, unidad de observación y variables
2. Tipos de variables en las tablas
3. Media, mediana, moda, desviación estándar y coeficiente de variación
4. Dato atípico y limpieza de datos (triggers)
5. Descripción del plantel
6. Correlación de Pearson y regresión lineal (altura vs. peso)
7. Distribución de frecuencias de ventas
8. Probabilidad frecuencial, condicional y complemento
9. Distribuciones binomial y de Poisson
10. Proporciones de tesorería y asistencia
11. Intervalo de confianza y prueba t de Welch
12. Conclusiones

> Ojo: la muestra es pequeña (5 jugadores y 6 ventas), así que los resultados de inferencia se presentan como ejemplo del método y no como conclusiones generales.
