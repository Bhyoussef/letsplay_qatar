class SearchModel {
  SearchModel({
    required this.data,
  });
  late final Data data;

  SearchModel.fromJson(Map<String, dynamic> json){
    data = Data.fromJson(json['data'] ?? {});
  }

  Map<String, dynamic> toJson() {
    final result = <String, dynamic>{};
    result['data'] = data.toJson();
    return result;
  }
}

class Data {
  Data({
    required this.currentPage,
    required this.data,
    required this.firstPageUrl,
    required this.from,
    required this.lastPage,
    required this.lastPageUrl,
    required this.links,
    this.nextPageUrl,
    required this.path,
    required this.perPage,
    this.prevPageUrl,
    required this.to,
    required this.total,
  });
  late final int? currentPage;
  late final List<SearchData>? data;
  late final String? firstPageUrl;
  late final int? from;
  late final int? lastPage;
  late final String? lastPageUrl;
  late final List<Links>? links;
  late final String? nextPageUrl;
  late final String? path;
  late final int? perPage;
  late final String? prevPageUrl;
  late final int? to;
  late final int? total;

  Data.fromJson(Map<String, dynamic> json){
    currentPage = json['current_page'];
    if (json['data'] != null) {
      data = List<SearchData>.from(
        json['data'].map((e) => SearchData.fromJson(e as Map<String, dynamic>))
      );
    } else {
      data = null;
    }
    firstPageUrl = json['first_page_url'];
    from = json['from'];
    lastPage = json['last_page'];
    lastPageUrl = json['last_page_url'];
    if (json['links'] != null) {
      links = List<Links>.from(
        json['links'].map((e) => Links.fromJson(e as Map<String, dynamic>))
      );
    } else {
      links = null;
    }
    nextPageUrl = json['next_page_url'];
    path = json['path'];
    perPage = json['per_page'];
    prevPageUrl = json['prev_page_url'];
    to = json['to'];
    total = json['total'];
  }

  Map<String, dynamic> toJson() {
    final result = <String, dynamic>{};
    result['current_page'] = currentPage;
    result['data'] = data?.map((e)=>e.toJson()).toList();
    result['first_page_url'] = firstPageUrl;
    result['from'] = from;
    result['last_page'] = lastPage;
    result['last_page_url'] = lastPageUrl;
    result['links'] = links?.map((e)=>e.toJson()).toList();
    result['next_page_url'] = nextPageUrl;
    result['path'] = path;
    result['per_page'] = perPage;
    result['prev_page_url'] = prevPageUrl;
    result['to'] = to;
    result['total'] = total;
    return result;
  }
}

class Links {
  Links({
    this.url,
    required this.label,
    required this.active,
  });
  late final String? url;
  late final String? label;
  late final bool? active;

  Links.fromJson(Map<String, dynamic> json){
    url = json['url'];
    label = json['label'];
    active = json['active'];
  }

  Map<String, dynamic> toJson() {
    final data = <String, dynamic>{};
    data['url'] = url;
    data['label'] = label;
    data['active'] = active;
    return data;
  }
}

class SearchData {
  SearchData({
    required this.id,
    required this.enName,
    required this.arName,
    required this.enDescription,
    required this.arDescription,
    required this.workingDays,
    required this.price,
    required this.mainImage,
    required this.fullAddress,
    required this.buildingNo,
    required this.zoneNo,
    required this.streetNo,
    required this.latitude,
    required this.longitude,
    required this.crFile,
    required this.status,
    required this.gender,
    required this.categoryId,
    required this.merchantId,
    required this.grassTypeId,
    required this.createdAt,
    required this.updatedAt,
  });
  late final int id;
  late final String enName;
  late final String arName;
  late final String enDescription;
  late final String arDescription;
  late final String workingDays;
  late final double price;
  late final String mainImage;
  late final String fullAddress;
  late final String buildingNo;
  late final String zoneNo;
  late final String streetNo;
  late final double latitude;
  late final double longitude;
  late final String crFile;
  late final bool status;
  late final String gender;
  late final int categoryId;
  late final int merchantId;
  late final int grassTypeId;
  late final String createdAt;
  late final String updatedAt;

  SearchData.fromJson(Map<String, dynamic> json){
    id = json['id'];
    enName = json['en_name'];
    arName = json['ar_name'];
    enDescription = json['en_description'];
    arDescription = json['ar_description'];
    workingDays = json['working_days'];
    price = json['price'].toDouble();
    mainImage = json['main_image'];
    fullAddress = json['full_address'];
    buildingNo = json['building_no'];
    zoneNo = json['zone_no'];
    streetNo = json['street_no'];
    latitude = json['latitude'].toDouble();
    longitude = json['longitude'].toDouble();
    crFile = json['cr_file'];
    status = json['status'];
    gender = json['gender'];
    categoryId = json['category_id'];
    merchantId = json['merchant_id'];
    grassTypeId = json['grass_type_id'];
    createdAt = json['created_at'];
    updatedAt = json['updated_at'];
  }

  Map<String, dynamic> toJson() {
    final data = <String, dynamic>{};
    data['id'] = id;
    data['en_name'] = enName;
    data['ar_name'] = arName;
    data['en_description'] = enDescription;
    data['ar_description'] = arDescription;
    data['working_days'] = workingDays;
    data['price'] = price;
    data['main_image'] = mainImage;
    data['full_address'] = fullAddress;
    data['building_no'] = buildingNo;
    data['zone_no'] = zoneNo;
    data['street_no'] = streetNo;
    data['latitude'] = latitude;
    data['longitude'] = longitude;
    data['cr_file'] = crFile;
    data['status'] = status;
    data['gender'] = gender;
    data['category_id'] = categoryId;
    data['merchant_id'] = merchantId;
    data['grass_type_id'] = grassTypeId;
    data['created_at'] = createdAt;
    data['updated_at'] = updatedAt;
    return data;
  }
}