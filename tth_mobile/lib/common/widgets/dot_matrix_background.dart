import 'package:flutter/material.dart';

class DotMatrixBackground extends StatelessWidget {
  final Widget child;

  const DotMatrixBackground({super.key, required this.child});

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: const BoxDecoration(
        color: Color(0xFFF8FAFC), // Slate 50 base
      ),
      child: Stack(
        children: [
          // Dot Pattern
          Positioned.fill(child: CustomPaint(painter: _DotPainter())),
          // Gradient Overlay (Subtle)
          Positioned.fill(
            child: DecoratedBox(
              decoration: BoxDecoration(
                gradient: LinearGradient(
                  begin: Alignment.topLeft,
                  end: Alignment.bottomRight,
                  colors: [
                    Colors.indigo.withAlpha(13),
                    Colors.purple.withAlpha(13),
                    Colors.white.withAlpha(0),
                  ],
                ),
              ),
            ),
          ),
          child,
        ],
      ),
    );
  }
}

class _DotPainter extends CustomPainter {
  @override
  void paint(Canvas canvas, Size size) {
    final paint = Paint()
      ..color = const Color(0xFFCBD5E1)
          .withAlpha(77) // Slate 300
      ..strokeWidth = 1.5
      ..style = PaintingStyle.fill;

    const double spacing = 24.0;

    for (double x = 0; x < size.width; x += spacing) {
      for (double y = 0; y < size.height; y += spacing) {
        canvas.drawCircle(Offset(x, y), 1.0, paint);
      }
    }
  }

  @override
  bool shouldRepaint(covariant CustomPainter oldDelegate) => false;
}
