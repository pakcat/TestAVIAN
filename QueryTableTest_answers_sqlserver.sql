/* 
  SQL Server script: create tables (A,B,C,D) + sample data
  then 5 queries that match the expected outputs in:
  `Soal Interview (Query Only).xlsx`
*/

USE [Test];
GO

IF OBJECT_ID(N'dbo.A', N'U') IS NOT NULL DROP TABLE dbo.A;
IF OBJECT_ID(N'dbo.B', N'U') IS NOT NULL DROP TABLE dbo.B;
IF OBJECT_ID(N'dbo.C', N'U') IS NOT NULL DROP TABLE dbo.C;
IF OBJECT_ID(N'dbo.D', N'U') IS NOT NULL DROP TABLE dbo.D;
GO

CREATE TABLE dbo.A (
  [Kode Baru] nvarchar(50) NOT NULL,
  [Kode Lama] nvarchar(50) NOT NULL
);

CREATE TABLE dbo.B (
  [Kode Toko] nvarchar(50) NOT NULL,
  [Nominal Transaksi] numeric(18, 0) NOT NULL
);

CREATE TABLE dbo.C (
  [Kode Toko] nvarchar(50) NOT NULL,
  [Area Sales] nvarchar(50) NOT NULL
);

CREATE TABLE dbo.D (
  [Kode Sales] nvarchar(50) NOT NULL,
  [Nama Sales] nvarchar(50) NOT NULL,
  [Area] varchar(1) NULL
);
GO

INSERT dbo.A ([Kode Baru], [Kode Lama]) VALUES (N'1', N'6');
INSERT dbo.A ([Kode Baru], [Kode Lama]) VALUES (N'2', N'');
INSERT dbo.A ([Kode Baru], [Kode Lama]) VALUES (N'3', N'7');
INSERT dbo.A ([Kode Baru], [Kode Lama]) VALUES (N'4', N'9');
INSERT dbo.A ([Kode Baru], [Kode Lama]) VALUES (N'5', N'8');

INSERT dbo.B ([Kode Toko], [Nominal Transaksi]) VALUES (N'1', CAST(1000 AS numeric(18, 0)));
INSERT dbo.B ([Kode Toko], [Nominal Transaksi]) VALUES (N'2', CAST(1000 AS numeric(18, 0)));
INSERT dbo.B ([Kode Toko], [Nominal Transaksi]) VALUES (N'4', CAST(1000 AS numeric(18, 0)));
INSERT dbo.B ([Kode Toko], [Nominal Transaksi]) VALUES (N'6', CAST(1000 AS numeric(18, 0)));
INSERT dbo.B ([Kode Toko], [Nominal Transaksi]) VALUES (N'7', CAST(1000 AS numeric(18, 0)));

INSERT dbo.C ([Kode Toko], [Area Sales]) VALUES (N'1', N'A');
INSERT dbo.C ([Kode Toko], [Area Sales]) VALUES (N'2', N'A');
INSERT dbo.C ([Kode Toko], [Area Sales]) VALUES (N'3', N'A');
INSERT dbo.C ([Kode Toko], [Area Sales]) VALUES (N'4', N'B');
INSERT dbo.C ([Kode Toko], [Area Sales]) VALUES (N'5', N'B');

INSERT dbo.D ([Kode Sales], [Nama Sales], [Area]) VALUES (N'A1', N'Alpha', N'A');
INSERT dbo.D ([Kode Sales], [Nama Sales], [Area]) VALUES (N'A2', N'Blue', N'A');
INSERT dbo.D ([Kode Sales], [Nama Sales], [Area]) VALUES (N'A3', N'Charlie', N'A');
INSERT dbo.D ([Kode Sales], [Nama Sales], [Area]) VALUES (N'B1', N'Delta', N'B');
INSERT dbo.D ([Kode Sales], [Nama Sales], [Area]) VALUES (N'B2', N'Echo', N'B');
GO

/* Helper: map transaksi (B) ke Kode Toko Baru */
WITH PenjualanMapped AS (
  SELECT
    COALESCE(NULLIF(a.[Kode Baru], N''), b.[Kode Toko]) AS [Kode Toko Baru],
    b.[Nominal Transaksi]
  FROM dbo.B b
  LEFT JOIN dbo.A a
    ON a.[Kode Lama] = b.[Kode Toko]
)
SELECT 1 AS [Soal], 'Q1' AS [Query];
GO

/* 1) Total penjualan berdasar Kode Toko Baru */
WITH PenjualanMapped AS (
  SELECT
    COALESCE(NULLIF(a.[Kode Baru], N''), b.[Kode Toko]) AS [Kode Toko Baru],
    b.[Nominal Transaksi]
  FROM dbo.B b
  LEFT JOIN dbo.A a
    ON a.[Kode Lama] = b.[Kode Toko]
)
SELECT
  [Kode Toko Baru],
  SUM([Nominal Transaksi]) AS [Nominal Transaksi]
FROM PenjualanMapped
GROUP BY [Kode Toko Baru]
ORDER BY [Kode Toko Baru];
GO

/* 2) Daftar toko yang transaksi berdasar Kode Toko Baru */
WITH PenjualanMapped AS (
  SELECT
    COALESCE(NULLIF(a.[Kode Baru], N''), b.[Kode Toko]) AS [Kode Toko Baru]
  FROM dbo.B b
  LEFT JOIN dbo.A a
    ON a.[Kode Lama] = b.[Kode Toko]
)
SELECT DISTINCT [Kode Toko Baru]
FROM PenjualanMapped
ORDER BY [Kode Toko Baru];
GO

/* 3) Toko dengan nominal transaksi terbesar berdasar Kode Toko Baru */
WITH PenjualanMapped AS (
  SELECT
    COALESCE(NULLIF(a.[Kode Baru], N''), b.[Kode Toko]) AS [Kode Baru],
    b.[Nominal Transaksi]
  FROM dbo.B b
  LEFT JOIN dbo.A a
    ON a.[Kode Lama] = b.[Kode Toko]
),
Agg AS (
  SELECT [Kode Baru], SUM([Nominal Transaksi]) AS [Nominal Transaksi]
  FROM PenjualanMapped
  GROUP BY [Kode Baru]
)
SELECT TOP (1) [Kode Baru], [Nominal Transaksi]
FROM Agg
ORDER BY [Nominal Transaksi] DESC, [Kode Baru];
GO

/* 4) Nama sales terakhir di areanya (per toko) */
WITH LatestSales AS (
  SELECT [Area], [Nama Sales]
  FROM (
    SELECT
      d.[Area],
      d.[Nama Sales],
      ROW_NUMBER() OVER (PARTITION BY d.[Area] ORDER BY d.[Kode Sales] DESC) AS rn
    FROM dbo.D d
  ) x
  WHERE x.rn = 1
)
SELECT
  c.[Kode Toko],
  ls.[Nama Sales]
FROM dbo.C c
JOIN LatestSales ls
  ON ls.[Area] = c.[Area Sales]
ORDER BY c.[Kode Toko];
GO

/* 5) Total nominal transaksi per sales terbaru */
WITH PenjualanMapped AS (
  SELECT
    COALESCE(NULLIF(a.[Kode Baru], N''), b.[Kode Toko]) AS [Kode Toko Baru],
    b.[Nominal Transaksi]
  FROM dbo.B b
  LEFT JOIN dbo.A a
    ON a.[Kode Lama] = b.[Kode Toko]
),
AreaTotals AS (
  SELECT
    c.[Area Sales] AS [Area],
    SUM(p.[Nominal Transaksi]) AS [Nominal Transaksi]
  FROM PenjualanMapped p
  JOIN dbo.C c
    ON c.[Kode Toko] = p.[Kode Toko Baru]
  GROUP BY c.[Area Sales]
),
LatestSales AS (
  SELECT [Area], [Nama Sales]
  FROM (
    SELECT
      d.[Area],
      d.[Nama Sales],
      ROW_NUMBER() OVER (PARTITION BY d.[Area] ORDER BY d.[Kode Sales] DESC) AS rn
    FROM dbo.D d
  ) x
  WHERE x.rn = 1
)
SELECT
  ls.[Nama Sales] AS [Kode Baru],
  at.[Nominal Transaksi]
FROM AreaTotals at
JOIN LatestSales ls
  ON ls.[Area] = at.[Area]
ORDER BY ls.[Nama Sales];
GO

