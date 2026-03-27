// Stub file for web compatibility

class CroppedFile {
  final String path;
  CroppedFile(this.path);
}

class ImageCropper {
  ImageCropper();
  
  Future<CroppedFile?> cropImage({
    required String sourcePath,
    CropStyle? cropStyle,
    List<CropAspectRatioPreset>? aspectRatioPresets,
    List<UiSettings>? uiSettings,
  }) async {
    // Web stub - return null for now
    return null;
  }
}

enum CropStyle { rectangle, circle }

enum CropAspectRatioPreset {
  original, square, ratio3x2, ratio4x3, ratio5x3, ratio5x4, ratio7x5, ratio16x9
}

class AndroidUiSettings {
  final String? toolbarTitle;
  final dynamic toolbarColor;
  final dynamic toolbarWidgetColor;
  final bool? showCropGrid;
  final dynamic activeControlsWidgetColor;
  final dynamic backgroundColor;
  final bool? hideBottomControls;
  final bool? lockAspectRatio;

  AndroidUiSettings({
    this.toolbarTitle,
    this.toolbarColor,
    this.toolbarWidgetColor,
    this.showCropGrid,
    this.activeControlsWidgetColor,
    this.backgroundColor,
    this.hideBottomControls,
    this.lockAspectRatio,
  });
}

class IOSUiSettings {
  final String? title;
  final bool? aspectRatioLockEnabled;

  IOSUiSettings({
    this.title,
    this.aspectRatioLockEnabled,
  });
}

abstract class UiSettings {}
