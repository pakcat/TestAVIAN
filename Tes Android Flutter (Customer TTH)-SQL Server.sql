USE [SFA_Testing]
GO

/****** Object:  Table [dbo].[BR_CustomerTTH]    Script Date: 20-Jun-23 8:51:45 AM ******/
SET ANSI_NULLS ON
GO
SET QUOTED_IDENTIFIER ON
GO
CREATE TABLE [dbo].[CustomerTTH](
	[ID] [bigint] IDENTITY(1,1) NOT NULL,
	[TTHNo] [nvarchar](30) NOT NULL,
	[SalesID] [nvarchar](50) NOT NULL,
	[TTOTTPNo] [nvarchar](30) NOT NULL,
	[CustID] [nvarchar](50) NOT NULL,
	[DocDate] [datetime] NULL,
	[Received] [tinyint] NULL,
	[ReceivedDate] [datetime] NULL,
	[FailedReason] [nvarchar](100) NULL,
) ON [PRIMARY]
GO
INSERT INTO [dbo].[CustomerTTH] (TTHNo,SalesID,TTOTTPNo,CustID,DocDate,Received,ReceivedDate,FailedReason) VALUES ('TTH-00A-2306-50137','00AC1A0103','TTOL-00A-2306-90079','00A01090002','2023-06-20 00:00:00.000',0,NULL,NULL)
INSERT INTO [dbo].[CustomerTTH] (TTHNo,SalesID,TTOTTPNo,CustID,DocDate,Received,ReceivedDate,FailedReason) VALUES ('TTH-00A-2306-50137','00AC1A0103','TTOL-00A-2306-90084','00A01090002','2023-06-20 00:00:00.000',0,NULL,NULL)
INSERT INTO [dbo].[CustomerTTH] (TTHNo,SalesID,TTOTTPNo,CustID,DocDate,Received,ReceivedDate,FailedReason) VALUES ('TTH-00A-2306-50137','00AC1A0103','TTOL-00A-2306-90083','00A01090002','2023-06-20 00:00:00.000',0,NULL,NULL)
INSERT INTO [dbo].[CustomerTTH] (TTHNo,SalesID,TTOTTPNo,CustID,DocDate,Received,ReceivedDate,FailedReason) VALUES ('TTH-00A-2306-50137','00AC1A0103','TTOL-00A-2306-90081','00A01090018','2023-06-20 00:00:00.000',0,NULL,NULL)
INSERT INTO [dbo].[CustomerTTH] (TTHNo,SalesID,TTOTTPNo,CustID,DocDate,Received,ReceivedDate,FailedReason) VALUES ('TTH-00A-2306-50137','00AC1A0103','TTOL-00A-2306-90082','00A01090018','2023-06-20 00:00:00.000',0,NULL,NULL)
INSERT INTO [dbo].[CustomerTTH] (TTHNo,SalesID,TTOTTPNo,CustID,DocDate,Received,ReceivedDate,FailedReason) VALUES ('TTH-00A-2306-50137','00AC1A0103','TTOL-00A-2306-90158','00A01090021','2023-06-20 00:00:00.000',0,NULL,NULL)
INSERT INTO [dbo].[CustomerTTH] (TTHNo,SalesID,TTOTTPNo,CustID,DocDate,Received,ReceivedDate,FailedReason) VALUES ('TTH-00A-2306-50137','00AC1A0103','TTOL-00A-2306-90086','00A01090033','2023-06-20 00:00:00.000',0,NULL,NULL)
INSERT INTO [dbo].[CustomerTTH] (TTHNo,SalesID,TTOTTPNo,CustID,DocDate,Received,ReceivedDate,FailedReason) VALUES ('TTH-00A-2306-50137','00AC1A0103','TTOL-00A-2306-90159','00A01090026','2023-06-20 00:00:00.000',0,NULL,NULL)
INSERT INTO [dbo].[CustomerTTH] (TTHNo,SalesID,TTOTTPNo,CustID,DocDate,Received,ReceivedDate,FailedReason) VALUES ('TTH-00A-2306-50137','00AC1A0103','TTOL-00A-2306-90089','00A01090026','2023-06-20 00:00:00.000',0,NULL,NULL)
INSERT INTO [dbo].[CustomerTTH] (TTHNo,SalesID,TTOTTPNo,CustID,DocDate,Received,ReceivedDate,FailedReason) VALUES ('TTH-00A-2306-50137','00AC1A0103','TTOL-00A-2306-90087','00A01090026','2023-06-20 00:00:00.000',0,NULL,NULL)


/****** Object:  Table [dbo].[BR_CustomerTTHDetail]    Script Date: 20-Jun-23 8:59:57 AM ******/
SET ANSI_NULLS ON
GO
SET QUOTED_IDENTIFIER ON
GO
CREATE TABLE [dbo].[CustomerTTHDetail](
	[ID] [bigint] IDENTITY(1,1) NOT NULL,
	[TTHNo] [nvarchar](30) NOT NULL,
	[TTOTTPNo] [nvarchar](30) NOT NULL,
	[Jenis] [nvarchar](50) NOT NULL,
	[Qty] [int] NOT NULL,
	[Unit] [nvarchar](10) NOT NULL,
) ON [PRIMARY]
GO
INSERT INTO [dbo].[CustomerTTHDetail] (TTHNo,TTOTTPNo,Jenis,Qty,Unit) VALUES ('TTH-00A-2306-50137','TTOL-00A-2306-90079','Emas 0.5 Gr',2,'Buah')
INSERT INTO [dbo].[CustomerTTHDetail] (TTHNo,TTOTTPNo,Jenis,Qty,Unit) VALUES ('TTH-00A-2306-50137','TTOL-00A-2306-90081','Voucher 100rb',1,'Lembar')
INSERT INTO [dbo].[CustomerTTHDetail] (TTHNo,TTOTTPNo,Jenis,Qty,Unit) VALUES ('TTH-00A-2306-50137','TTOL-00A-2306-90082','Voucher 50rb',5,'Lembar')
INSERT INTO [dbo].[CustomerTTHDetail] (TTHNo,TTOTTPNo,Jenis,Qty,Unit) VALUES ('TTH-00A-2306-50137','TTOL-00A-2306-90083','Emas 1 Gr',2,'Buah')
INSERT INTO [dbo].[CustomerTTHDetail] (TTHNo,TTOTTPNo,Jenis,Qty,Unit) VALUES ('TTH-00A-2306-50137','TTOL-00A-2306-90084','Emas 5 Gr',1,'Buah')
INSERT INTO [dbo].[CustomerTTHDetail] (TTHNo,TTOTTPNo,Jenis,Qty,Unit) VALUES ('TTH-00A-2306-50137','TTOL-00A-2306-90086','Voucher 50rb',1,'Lembar')
INSERT INTO [dbo].[CustomerTTHDetail] (TTHNo,TTOTTPNo,Jenis,Qty,Unit) VALUES ('TTH-00A-2306-50137','TTOL-00A-2306-90087','Voucher 50rb',5,'Lembar')
INSERT INTO [dbo].[CustomerTTHDetail] (TTHNo,TTOTTPNo,Jenis,Qty,Unit) VALUES ('TTH-00A-2306-50137','TTOL-00A-2306-90089','Voucher 100rb',1,'Lembar')
INSERT INTO [dbo].[CustomerTTHDetail] (TTHNo,TTOTTPNo,Jenis,Qty,Unit) VALUES ('TTH-00A-2306-50137','TTOL-00A-2306-90158','Emas 0.5 Gr',3,'Buah')
INSERT INTO [dbo].[CustomerTTHDetail] (TTHNo,TTOTTPNo,Jenis,Qty,Unit) VALUES ('TTH-00A-2306-50137','TTOL-00A-2306-90159','Voucher 150rb',1,'Lembar')


/****** Object:  Table [dbo].[BR_Customer]    Script Date: 20-Jun-23 9:00:54 AM ******/
SET ANSI_NULLS ON
GO
SET QUOTED_IDENTIFIER ON
GO
CREATE TABLE [dbo].[Customer](
	[CustID] [nvarchar](50) NOT NULL,
	[Name] [nvarchar](100) NOT NULL,
	[Address] [nvarchar](200) NULL,
	[BranchCode] [nvarchar](5) NULL,
	[PhoneNo] [nvarchar](50) NULL,
) ON [PRIMARY]
GO
INSERT INTO [dbo].[Customer] (CustID,Name,Address,BranchCode,PhoneNo) VALUES ('00A01090002','Mirza','Tengku Iskandar 5','00A','+6285277163045')
INSERT INTO [dbo].[Customer] (CustID,Name,Address,BranchCode,PhoneNo) VALUES ('00A01090018','Bintang Mandiri','Tengku Iskandari (Blang Bintang Lama)','00A','+6281360084071')
INSERT INTO [dbo].[Customer] (CustID,Name,Address,BranchCode,PhoneNo) VALUES ('00A01090021','Varia Muge Profil','T. Iskandar, Lam Glumpang','00A','+628126982982')
INSERT INTO [dbo].[Customer] (CustID,Name,Address,BranchCode,PhoneNo) VALUES ('00A01090026','Puga Jaya','Kebun Raya Sp.4 Pineung Lamgugop','00A','+6285277273340')
INSERT INTO [dbo].[Customer] (CustID,Name,Address,BranchCode,PhoneNo) VALUES ('00A01090033','Mandiri Baru','T Iskandar 4 Lamglumpang','00A','+6282367767579')

/****** Object:  Table [dbo].[BR_MobileConfig]    Script Date: 20-Jun-23 9:05:29 AM ******/
SET ANSI_NULLS ON
GO
SET QUOTED_IDENTIFIER ON
GO
CREATE TABLE [dbo].[MobileConfig](
	[ID] [bigint] IDENTITY(1,1) NOT NULL,
	[BranchCode] [nvarchar](5) NULL,
	[Name] [nvarchar](100) NULL,
	[Description] [nvarchar](300) NULL,
	[Value] [nvarchar](300) NULL,
) ON [PRIMARY]
GO
INSERT INTO [dbo].[MobileConfig] ([BranchCode],[Name],[Description],[Value]) VALUES ('00A','SUMMARY TTH','Summary TTH','Emas 0.5 Gr|Emas 1 Gr|Emas 5 Gr|Emas 100 Gr|Voucher 50rb|Voucher 100rb')
